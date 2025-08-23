<?php
require 'includes/config.php';
include 'includes/header.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o filme foi solicitado
if (!isset($_GET['id'])) {
    echo "<p>Filme não especificado.</p>";
    include 'includes/footer.php';
    exit;
}

$filmeId = $_GET['id'];

// Buscar dados do filme
$stmt = $pdo->prepare("SELECT * FROM filmes WHERE FilmeID = ?");
$stmt->execute([$filmeId]);
$filme = $stmt->fetch();

if (!$filme) {
    echo "<p>Filme não encontrado.</p>";
    include 'includes/footer.php';
    exit;
}

// Inserir novo comentário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'])) {
    if (!isset($_SESSION['UsuarioID'])) {
        echo "<p style='color:red;'>Você precisa estar logado para comentar.</p>";
    } else {
        $texto = trim($_POST['comentario']);
        if (!empty($texto)) {
            $stmt = $pdo->prepare("INSERT INTO comentarios (UsuarioID, TipoConteudo, ConteudoID, Texto) VALUES (?, 'filme', ?, ?)");
            $stmt->execute([$_SESSION['UsuarioID'], $filmeId, $texto]);
            header("Location: filme.php?id=$filmeId");
            exit;
        }
    }
}

// Buscar comentários
$stmt = $pdo->prepare("
    SELECT c.Texto, c.DataComentario, u.Nome_Usuario
    FROM comentarios c
    JOIN cadastro_usuario u ON c.UsuarioID = u.UsuarioID
    WHERE c.TipoConteudo = 'filme' AND c.ConteudoID = ?
    ORDER BY c.DataComentario DESC
");
$stmt->execute([$filmeId]);
$comentarios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($filme['Titulo']) ?> – Comentários</title>
    <link rel="stylesheet" href="global filmes.css" />
   
</head>
<body>

<div class="container">
    <h1><?= htmlspecialchars($filme['Titulo']) ?> (<?= date('Y', strtotime($filme['Data_Lancamento'])) ?>)</h1>
    <div class="capa-filme">
    <?php
    // Remove qualquer 'img/' que já exista no nome do arquivo
    $nomeArquivo = str_replace('img/', '', $filme['Capa']);
    
    // Constrói o caminho correto uma única vez
    $caminhoImagem = 'img/' . $nomeArquivo;
    
    // Verifica se o arquivo existe
    if (file_exists($caminhoImagem)) {
        echo '<img src="' . $caminhoImagem . '" 
              alt="Capa do filme ' . htmlspecialchars($filme['Titulo']) . '"
              onerror="this.style.display=\'none\';this.parentElement.innerHTML=\'<div class=\'sem-capa\'>Capa não carregada</div>\'" />';
    } else {
        echo '<div class="sem-capa">Capa não encontrada</div>';
        // DEBUG - Mostra o caminho esperado (remova em produção)
        echo '<div style="font-size:0.8em;color:#999">Caminho: ' . htmlspecialchars($caminhoImagem) . '</div>';
    }
    ?>
</div>
    <p><?= htmlspecialchars($filme['Descricao']) ?></p>

    <h2>💬 Comentários</h2>
    <?php if (count($comentarios) === 0): ?>
        <p>Nenhum comentário ainda. Seja o primeiro a opinar!</p>
    <?php else: ?>
        <?php foreach ($comentarios as $c): ?>
            <div class="comentario">
                <strong><?= htmlspecialchars($c['Nome_Usuario']) ?></strong>
                <em><?= date('d/m/Y H:i', strtotime($c['DataComentario'])) ?></em>
                <p><?= nl2br(htmlspecialchars($c['Texto'])) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form class="form-comentario" method="post">
        <textarea name="comentario" placeholder="Deixe seu comentário..." required></textarea>
        <button type="submit">Enviar Comentário</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
