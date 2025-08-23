<?php
require '../includes/config.php';

$mensagem = '';

// Atualizar nota (quando o formulário é enviado)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($_POST['tipo'] === 'filme') {
    $id = $_POST['item'];
    $nota = $_POST['nota'];
    $stmt = $pdo->prepare("UPDATE filmes SET Nota = ? WHERE FilmeID = ?");
    $stmt->execute([$nota, $id]);
    $mensagem = "Nota do filme atualizada com sucesso!";
  } elseif ($_POST['tipo'] === 'serie') {
    $id = $_POST['item'];
    $nota = $_POST['nota'];
    $stmt = $pdo->prepare("UPDATE series SET Nota = ? WHERE SerieID = ?");
    $stmt->execute([$nota, $id]);
    $mensagem = "Nota da série atualizada com sucesso!";
  }
}

// Buscar títulos
$filmes = $pdo->query("SELECT FilmeID AS id, Titulo FROM filmes")->fetchAll();
$series = $pdo->query("SELECT SerieID AS id, Titulo FROM series")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Painel de Avaliações</title>
  <style>
    body { font-family: sans-serif; background: #f2f2f2; padding: 20px; }
    .container { background: #fff; padding: 30px; border-radius: 8px; max-width: 500px; margin: auto; }
    select, input[type=number], button { width: 100%; padding: 10px; margin: 10px 0; }
    h2 { text-align: center; }
    .msg { color: green; text-align: center; margin-bottom: 20px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>🎬 Atualizar Avaliação de Filmes & Séries</h2>

    <?php if ($mensagem): ?>
      <p class="msg"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <form method="post">
      <label for="tipo">Tipo:</label>
      <select name="tipo" id="tipo" required>
        <option value="filme">Filme</option>
        <option value="serie">Série</option>
      </select>

      <label for="item">Título:</label>
      <select name="item" id="item" required>
        <optgroup label="Filmes">
          <?php foreach ($filmes as $filme): ?>
            <option value="<?= $filme['id'] ?>"><?= htmlspecialchars($filme['Titulo']) ?></option>
          <?php endforeach; ?>
        </optgroup>
        <optgroup label="Séries">
          <?php foreach ($series as $serie): ?>
            <option value="<?= $serie['id'] ?>"><?= htmlspecialchars($serie['Titulo']) ?></option>
          <?php endforeach; ?>
        </optgroup>
      </select>

      <label for="nota">Nota (0 a 5):</label>
      <input type="number" step="0.1" min="0" max="5" name="nota" required>

      <button