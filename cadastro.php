<?php
require 'includes/config.php';
include 'includes/header.php';

// Buscar gêneros para o checkbox
$generos = $pdo->query('SELECT * FROM generos')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome_usuario'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Debug rápido - mostrar dados recebidos
    // echo '<pre>'; print_r($_POST); print_r($_FILES); echo '</pre>';

    // Hash da senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Processa o upload da foto
    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $diretorio = 'uploads/';
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }

        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nomeFoto = uniqid() . '.' . $ext;
        $caminhoFoto = $diretorio . $nomeFoto;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminhoFoto)) {
            $foto = $caminhoFoto;
        } else {
            echo "<p style='color:red'>Erro ao enviar a foto.</p>";
        }
    }

    // Insere o usuário no banco
    $stmt = $pdo->prepare('INSERT INTO cadastro_usuario (Nome_Usuario, Email, Senha, Foto) VALUES (?, ?, ?, ?)');

    try {
        $stmt->execute([$nome, $email, $senhaHash, $foto]);
        $usuarioID = $pdo->lastInsertId();

        // Insere os interesses (gêneros)
        if (!empty($_POST['generos'])) {
            foreach ($_POST['generos'] as $generoID) {
                $stmtGenero = $pdo->prepare('INSERT INTO usuario_generos (UsuarioID, GeneroID) VALUES (?, ?)');
                $stmtGenero->execute([$usuarioID, $generoID]);
            }
        }

        echo "<p style='color:green;'>Usuário cadastrado com sucesso!</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Erro: " . $e->getMessage() . "</p>";
    }
}
?>

<form method="POST" action="cadastro.php" enctype="multipart/form-data">
    <input type="text" name="nome_usuario" placeholder="Nome" required>
    <input type="text" name="email" placeholder="E-mail" required>
    <input type="password" name="senha" placeholder="Senha" required>

    <h4>Escolha sua foto:</h4>
    <input type="file" name="foto">

    <h4>Escolha seus gêneros favoritos:</h4>
    <?php foreach ($generos as $genero): ?>
        <label>
            <input type="checkbox" name="generos[]" value="<?= $genero['GeneroID'] ?>">
            <?= htmlspecialchars($genero['Nome_genero']) ?>
        </label><br>
    <?php endforeach; ?>

    <button type="submit">Cadastrar</button>
</form>

<?php include 'includes/footer.php'; ?>
