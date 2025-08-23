<?php
require 'includes/config.php';
include 'includes/header.php';

// Verifica login usando chave certa
if (!isset($_SESSION['UsuarioID'])) {
  header('Location: login.php');
  exit;
}

// Busca dados do usuário usando UsuarioID
$stmt = $pdo->prepare('SELECT * FROM cadastro_usuario WHERE UsuarioID = ?');
$stmt->execute([$_SESSION['UsuarioID']]);
$usuario = $stmt->fetch();

if (!$usuario) {
  echo "<p>Usuário não encontrado.</p>";
  exit;
}

// Atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $_POST['Nome_Usuario'] ?? $usuario['Nome_Usuario'];
  $email = $_POST['Email'] ?? $usuario['Email'];
  $senha = $_POST['Senha'] ?? null;

  if (!empty($senha)) {
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
  } else {
    $senhaHash = $usuario['senha'];
  }

  // Foto
  $foto = $usuario['foto'];
  if (!empty($_FILES['foto']['name'])) {
    $dir = 'uploads/';
    if (!is_dir($dir)) mkdir($dir);
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nomeFoto = uniqid() . '.' . $ext;
    $caminho = $dir . $nomeFoto;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho)) {
      $foto = $caminho;
    }
  }

  $stmt = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, senha = ?, foto = ? WHERE UsuarioID = ?');
  $stmt->execute([$nome, $email, $senhaHash, $foto, $_SESSION['UsuarioID']]);

  echo "<p style='color:green;'>Perfil atualizado!</p>";

  // Atualiza variáveis
  $usuario['Nome_Usuario'] = $nome;
  $usuario['Email'] = $email;
  $usuario['Senha'] = $senhaHash;
  $usuario['Foto'] = $foto;
}
?>

<h1>Seu Perfil</h1>

<p><strong>Nome:</strong> <?= htmlspecialchars($usuario['Nome_Usuario']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($usuario['Email']) ?></p>
<?php if ($usuario['Foto']): ?>
  <p><img src="<?= htmlspecialchars($usuario['Foto']) ?>" alt="Foto" width="150"></p>
<?php endif; ?>

<h2>Editar Perfil</h2>

<form method="POST" enctype="multipart/form-data">
  <input type="text" name="Nome_Usuario" value="<?= htmlspecialchars($usuario['Nome_Usuario']) ?>" required><br>
  <input type="text" name="Email" value="<?= htmlspecialchars($usuario['Email']) ?>" required><br>
  <input type="password" name="senha" placeholder="Nova senha (opcional)"><br>
  <input type="file" name="foto"><br>
  <button type="submit">Salvar Alterações</button>
</form>

<p><a href="logout.php">Sair</a></p>

<?php include 'includes/footer.php'; ?>

