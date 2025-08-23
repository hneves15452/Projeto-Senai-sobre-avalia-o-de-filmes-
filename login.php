<?php
require 'includes/config.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Busca o usuário no banco
    $stmt = $pdo->prepare('SELECT * FROM cadastro_usuario WHERE Email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['Senha'])) {
        // Login OK
        session_start();
        $_SESSION['UsuarioID'] = $usuario['UsuarioID'];
        header('Location: perfil.php');
        exit;
    } else {
        $erro = "E-mail ou senha inválidos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <div id="login">
        <div class="caixa">
            <img src="img/logo.jpg" alt="Logo">
            <h1>LOGIN</h1>

            <?php if (!empty($erro)): ?>
                <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="email">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="senha">
                    <input type="password" name="senha" placeholder="Senha" required>
                </div>

                <div class="entrar">
                    <p>Ainda não tem uma conta? <a href="cadastro.php">Crie uma.</a></p>
                    <input type="submit" value="Entrar">
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>