<?php
require 'includes/config.php';

$Titulo = isset($_GET['titulo']) ? trim($_GET['titulo']) : '';
$Nome_genero = isset($_GET['genero']) ? trim($_GET['genero']) : '';
$resultados = [];

if ($Titulo || $Nome_genero) {
    $queryParts = [];

    // Filmes
    $filmeQuery = "SELECT f.*, g.Nome_genero, 'filme' AS tipo 
                   FROM filmes f 
                   JOIN generos g ON f.GeneroID = g.GeneroID 
                   WHERE 1=1";
    if ($Titulo) {
        $filmeQuery .= " AND f.Titulo LIKE :titulo_filme";
    }
    if ($Nome_genero) {
        $filmeQuery .= " AND g.Nome_genero LIKE :genero_filme";
    }
    $queryParts[] = $filmeQuery;

    // Séries
    $serieQuery = "SELECT s.*, g.Nome_genero, 'serie' AS tipo 
                   FROM series s 
                   JOIN generos g ON s.GeneroID = g.GeneroID 
                   WHERE 1=1";
    if ($Titulo) {
        $serieQuery .= " AND s.Titulo LIKE :titulo_serie";
    }
    if ($Nome_genero) {
        $serieQuery .= " AND g.Nome_genero LIKE :genero_serie";
    }
    $queryParts[] = $serieQuery;

    $finalQuery = implode(" UNION ", $queryParts) . " ORDER BY Data_Lancamento DESC";

    $stmt = $pdo->prepare($finalQuery);

    // Bind apenas se os campos forem usados
    if ($Titulo) {
        $stmt->bindValue(':titulo_filme', "%$Titulo%");
        $stmt->bindValue(':titulo_serie', "%$Titulo%");
    }
    if ($Nome_genero) {
        $stmt->bindValue(':genero_filme', "%$Nome_genero%");
        $stmt->bindValue(':genero_serie', "%$Nome_genero%");
    }

    $stmt->execute();
    $resultados = $stmt->fetchAll();
}
?>
<?php if (!empty($resultados)): ?>
  <h2 style="text-align:center;">Resultados da pesquisa</h2>
  <div class="grid-content">
    <?php foreach ($resultados as $item): 
      $link = $item['tipo'] === 'filme' ? "filme.php?id={$item['FilmeID']}" : "serie.php?id={$item['SerieID']}";
    ?>
      <a href="<?= $link ?>" class="content-item">
        <img src="<?= htmlspecialchars($item['Capa']) ?>" alt="<?= htmlspecialchars($item['Titulo']) ?>">
        <div class="content-overlay">
          <h3><?= htmlspecialchars($item['Titulo']) ?></h3>
          <p><?= date('Y', strtotime($item['Data_Lancamento'])) ?></p>
          <span class="content-type"><?= ucfirst($item['tipo']) ?></span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <p style="text-align:center;">Nenhum resultado encontrado.</p>
<?php endif; ?>

