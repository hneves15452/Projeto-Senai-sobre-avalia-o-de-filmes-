<?php
require '../includes/config.php';

// Garante que a sessão está ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['AdminID'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel Administrativo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f3f3;
      padding: 20px;
    }
    h1 {
      color: #333;
    }
    ul {
      list-style: none;
      padding: 0;
    }
    li a {
      display: block;
      background: #007BFF;
      color: white;
      padding: 10px;
      margin-bottom: 8px;
      text-decoration: none;
      border-radius: 5px;
      width: 250px;
    }
    li a:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

<h1>Painel Administrativo</h1>
<ul>
  <ul>
  <li><a href="filmes.php">🎬 Gerenciar Filmes</a></li>
  <li><a href="series.php">📺 Gerenciar Séries</a></li>
  <li><a href="avaliações.php">⭐ Gerenciar Avaliações</a></li>
  <li><a href="admin_emails.php">📬 Gerenciar E-mails</a></li>
  <li><a href="cadastro_admin.php">🧑‍💼 Cadastrar Novo Admin</a></li>
  <li><a href="logout.php">🚪 Sair</a></li>
</ul>

</ul>

</body>
</html>

</html>
