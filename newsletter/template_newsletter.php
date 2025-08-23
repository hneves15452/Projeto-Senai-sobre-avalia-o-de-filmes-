<?php
function renderNewsletter($usuario, $novidades, $favoritos, $classico, $topSemana, $surpresa) {
  ob_start();
  ?>
  <!DOCTYPE html>
  <html lang="pt-BR">
  <head>
    <meta charset="UTF-8">
    <title>Newsletter Semanal</title>
    <style>
      body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; color: #333; }
      .container { background: #fff; padding: 30px; border-radius: 8px; max-width: 700px; margin: auto; }
      h1, h2 { color: #2c3e50; }
      .item { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
      .item img { width: 120px; border-radius: 6px; margin-bottom: 10px; }
      .avaliacao { color: #f39c12; font-weight: bold; }
      .btn { display: inline-block; padding: 8px 12px; background: #3498db; color: #fff; text-decoration: none; border-radius: 5px; margin-top: 8px; }
      .rodape { font-size: 12px; color: #aaa; margin-top: 40px; text-align: center; }
    </style>
  </head>
  <body>
    <div class="container">
      <h1>🎬 Seu Resumão da Semana – Filmes & Séries</h1>
      <p>Fala, <?= htmlspecialchars($usuario['nome']) ?>! Chegou sua curadoria personalizada pra essa semana. Prepare a pipoca 🍿</p>

      <h2>🔥 Novidades Quentes</h2>
      <?php foreach ($novidades as $item): ?>
        <div class="item">
          <img src="<?= htmlspecialchars($item['capa']) ?>" alt="Capa">
          <h3><?= htmlspecialchars($item['titulo']) ?> (<?= htmlspecialchars($item['ano']) ?>)</h3>
          <p class="avaliacao">Avaliação: <?= number_format($item['avaliacao'], 1) ?> / 5 <?= str_repeat('⭐', round($item['avaliacao'])) ?></p>
          <p><?= htmlspecialchars($item['descricao']) ?></p>
          <a class="btn" href="<?= htmlspecialchars($item['link']) ?>">Ver no catálogo</a>
        </div>
      <?php endforeach; ?>

      <h2>🧡 Seus Gêneros Favoritos</h2>
      <?php foreach ($favoritos as $genero => $itens): ?>
        <h3><?= htmlspecialchars($genero) ?></h3>
        <?php foreach ($itens as $item): ?>
          <div class="item">
            <h4><?= htmlspecialchars($item['titulo']) ?> (<?= htmlspecialchars($item['ano']) ?>)</h4>
            <p>Avaliação: <?= number_format($item['avaliacao'], 1) ?> / 5 <?= str_repeat('⭐', round($item['avaliacao'])) ?></p>
            <a class="btn" href="<?= htmlspecialchars($item['link']) ?>">Ver no catálogo</a>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>

      <h2>🎞️ Clássico Esquecido</h2>
      <div class="item">
        <strong><?= htmlspecialchars($classico['titulo']) ?></strong><br>
        <img src="<?= htmlspecialchars($classico['capa']) ?>" alt="Capa clássica"><br>
        <p><?= htmlspecialchars($classico['descricao']) ?></p>
        <a class="btn" href="<?= htmlspecialchars($classico['link']) ?>">Redescobrir</a>
      </div>

      <h2>📊 Top da Semana — Mais Bem Avaliados</h2>
      <?php foreach ($topSemana as $item): ?>
        <p>⭐ <?= htmlspecialchars($item['titulo']) ?> — Nota: <?= number_format($item['avaliacao'], 1) ?> / 5</p>
      <?php endforeach; ?>

      <h2>🎁 Descubra Fora da Bolha</h2>
      <div class="item">
        <p><strong><?= htmlspecialchars($surpresa['titulo']) ?></strong> — uma recomendação inesperada pra sair do comum!</p>
        <a class="btn" href="<?= htmlspecialchars($surpresa['link']) ?>">Ver recomendação</a>
      </div>

      <div class="rodape">
        <hr>
        <p>🗨️ Tem sugestões? <a href="mailto:contato@seusite.com">Fale com a gente</a></p>
        <p>📱 Siga: <a href="#">Instagram</a> • <a href="#">Twitter</a></p>
        <p>🔕 Não quer mais receber? <a href="#">Descadastrar-se</a></p>
      </div>
    </div>
  </body>
  </html>
  <?php
  return ob_get_clean();
}
