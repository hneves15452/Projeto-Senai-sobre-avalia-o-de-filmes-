<?php
require '../includes/config.php';

// 🔄 Atualização ou remoção de e-mail
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['remover'])) {
    $stmt = $pdo->prepare("DELETE FROM cadastro_usuario WHERE UsuarioID = ?");
    $stmt->execute([$_POST['Usuario_id']]);
  } elseif (isset($_POST['atualizar'])) {
    $stmt = $pdo->prepare("UPDATE cadastro_usuario SET Email = ? WHERE UsuarioID = ?");
    $stmt->execute([$_POST['Email'], $_POST['usuario_id']]);
  }
}

// 🔍 Buscar todos os e-mails
$usuarios = $pdo->query("SELECT UsuarioID, Nome_Usuario, Email FROM cadastro_usuario ORDER BY Nome_Usuario")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Gerenciar E-mails</title>
  <style>
    body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
    table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
    th, td { padding: 10px; border-bottom: 1px solid #ccc; text-align: left; }
    form { display: inline; }
    input[type=email] { width: 80%; padding: 6px; }
    button { padding: 6px 12px; }
  </style>
</head>
<body>
  <h2>📬 Gerenciar E-mails Cadastrados</h2>
  <table>
    <tr>
      <th>Nome</th>
      <th>E-mail</th>
      <th>Ações</th>
    </tr>
    <?php foreach ($usuarios as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['Nome_Usuario']) ?></td>
        <td>
          <form method="post">
            <input type="hidden" name="usuario_id" value="<?= $u['UsuarioID'] ?>">
            <input type="email" name="email" value="<?= htmlspecialchars($u['Email']) ?>" required>
            <button type="submit" name="atualizar">Salvar</button>
          </form>
        </td>
        <td>
          <form method="post" onsubmit="return confirm('Remover este usuário?')">
            <input type="hidden" name="usuario_id" value="<?= $u['UsuarioID'] ?>">
            <button type="submit" name="remover">Remover</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
