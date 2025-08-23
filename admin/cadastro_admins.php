<?php
require '../includes/config.php';

// Inicia a sessão, se ainda não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Criptografa a senha
    $senhaSegura = password_hash($senha, PASSWORD_DEFAULT);

    // Prepara o insert
    $stmt = $pdo->prepare("INSERT INTO admin_users (Nome, Email, Senha) VALUES (?, ?, ?)");

    try {
        $stmt->execute([$nome, $email, $senhaSegura]);
        $mensagem = "Administrador cadastrado com sucesso!";
    } catch (PDOException $e) {
        $mensagem = "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>

<h1>Cadastrar Novo Admin</h1>
<?php if (!empty($mensagem)) echo "<p style='color:green;'>$mensagem</p>"; ?>

<form method="POST">
  <input type="text" name="nome" placeholder="Nome" required><br>
  <input type="email" name="email" placeholder="E-mail" required><br>
  <input type="password" name="senha" placeholder="Senha" required><br>
  <button type="submit">Cadastrar</button>
</form>
