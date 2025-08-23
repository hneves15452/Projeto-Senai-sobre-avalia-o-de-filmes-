<?php
require '../includes/config.php';

if (isset($_SESSION['AdminID'])) {
  header('Location: dashboard.php'); // Página inicial do painel
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $senha = $_POST['senha'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE Email = ?");
  $stmt->execute([$email]);
  $admin = $stmt->fetch();

  if ($admin && password_verify($senha, $admin['Senha'])) {
    $_SESSION['AdminID'] = $admin['AdminID'];
    header('Location: dashboard.php');
    exit;
  } else {
    $erro = "E-mail ou senha inválidos!";
  }
}
?>

<h1>Login Admin</h1>
<?php if (!empty($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

<form method="POST">
  <input type="email" name="email" placeholder="E-mail" required><br>
  <input type="password" name="senha" placeholder="Senha" required><br>
  <button type="submit">Entrar</button>
</form>