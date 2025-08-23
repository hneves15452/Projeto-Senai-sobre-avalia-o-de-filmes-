<?php
require 'includes/config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
  header("Location: catalogo_misto.php");
  exit;
}

$serieId = $_GET['id'];

$stmt = $pdo->prepare("SELECT s.*, g.Nome_genero FROM series s JOIN generos g ON s.GeneroID = g.GeneroID WHERE s.SerieID = ?");
$stmt->execute([$serieId]);
$serie = $stmt->fetch();

if (!$serie) {
  header("Location: catalogo_misto.php");
  exit;
}

// Comentários
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'])) {
  if (!isset($_SESSION['UsuarioID'])) {
    $erro = "Você precisa estar logado para comentar.";
  } else {
    $texto = trim($_POST['comentario']);
    if (!empty($texto)) {
      $stmt = $pdo->prepare("INSERT INTO comentarios (UsuarioID, TipoConteudo, ConteudoID, Texto) VALUES (?, 'serie', ?, ?)");
      $stmt->execute([$_SESSION['UsuarioID'], $serieId, $texto]);
      header("Location: serie.php?id=$serieId");
      exit;
    }
  }
}

$stmt = $pdo->prepare("
  SELECT c.Texto, c.DataComentario, u.Nome_Usuario
  FROM comentarios c
  JOIN cadastro_usuario u ON c.UsuarioID = u.UsuarioID
  WHERE c.TipoConteudo = 'serie' AND c.ConteudoID = ?
  ORDER BY c.DataComentario DESC
");
$stmt->execute([$serieId]);
$comentarios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($serie['Titulo']) ?> - Detalhes</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="content-detail">
  <div class="detail-header" style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?= htmlspecialchars($serie['Capa']) ?>')">
    <div class="detail-content">
      <h1><?= htmlspecialchars($serie['Titulo']) ?> (<?= date('Y', strtotime($serie['Data_Lancamento'])) ?>)</h1>
      <div class="detail-meta">
        <span><?= htmlspecialchars($serie['Nome_genero']) ?></span>
        <span>Série</span>
      </div>
      <p><?= htmlspecialchars($serie['Descricao']) ?></p>
    </div>
  </div>
  
  <div class="detail-body">
    <div class="detail-comments">
      <h2>Comentários</h2>
      <?php if (count($comentarios) === 0): ?>
        <p>Nenhum comentário ainda. Seja o primeiro a opinar!</p>
      <?php else: ?>
        <?php foreach ($comentarios as $c): ?>
          <div class="comment">
            <strong><?= htmlspecialchars($c['Nome_Usuario']) ?></strong>
            <em><?= date('d/m/Y H:i', strtotime($c['DataComentario'])) ?></em>
            <p><?= nl2br(htmlspecialchars($c['Texto'])) ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
      
      <h3>Deixe seu comentário</h3>
      <form method="post" class="comment-form">
        <textarea name="comentario" placeholder="Escreva seu comentário..." required></textarea>
        <button type="submit">Enviar</button>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
