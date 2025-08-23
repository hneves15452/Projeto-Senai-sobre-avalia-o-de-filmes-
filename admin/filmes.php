<?php
require 'includes/config.php';
include 'includes/header.php';

// Busca todos os gêneros
$generos = $pdo->query("SELECT * FROM generos")->fetchAll();

// Pesquisa
$termo = $_GET['search'] ?? '';
$tag = $_GET['tag'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Catálogo Misto</title>
  <link rel="stylesheet" href="css/estilos.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="hero">
  <div class="hero-content">
    <h1>Bem-vindo ao Catálogo Misto</h1>
    
    <!-- Barra de pesquisa -->
    <form class="search-form" action="catalogo_misto.php" method="get">
      <input type="text" name="search" placeholder="Pesquisar por título..." value="<?= htmlspecialchars($termo) ?>">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>
    
    <!-- Tags populares -->
    <div class="tags">
      <a href="catalogo_misto.php?tag=acao" class="tag <?= $tag == 'acao' ? 'active' : '' ?>">Ação</a>
      <a href="catalogo_misto.php?tag=drama" class="tag <?= $tag == 'drama' ? 'active' : '' ?>">Drama</a>
      <a href="catalogo_misto.php?tag=comedia" class="tag <?= $tag == 'comedia' ? 'active' : '' ?>">Comédia</a>
      <a href="catalogo_misto.php" class="tag">Limpar filtros</a>
    </div>
  </div>
</div>

<div class="catalogo-container">
  <?php if ($termo || $tag): ?>
    <!-- Resultados da pesquisa -->
    <h2>Resultados para "<?= htmlspecialchars($termo ?: $tag) ?>"</h2>
    <div class="grid-content">
      <?php
      $query = "SELECT *, 'filme' as tipo FROM filmes WHERE 1=1";
      if ($termo) {
        $query .= " AND Titulo LIKE :termo";
      }
      if ($tag) {
        $query .= " AND GeneroID IN (SELECT GeneroID FROM generos WHERE Nome_genero LIKE :tag)";
      }
      
      $query .= " UNION SELECT *, 'serie' as tipo FROM series WHERE 1=1";
      if ($termo) {
        $query .= " AND Titulo LIKE :termo";
      }
      if ($tag) {
        $query .= " AND GeneroID IN (SELECT GeneroID FROM generos WHERE Nome_genero LIKE :tag)";
      }
      
      $stmt = $pdo->prepare($query);
      if ($termo) {
        $stmt->bindValue(':termo', "%$termo%");
      }
      if ($tag) {
        $stmt->bindValue(':tag', "%$tag%");
      }
      $stmt->execute();
      $resultados = $stmt->fetchAll();
      
      if (count($resultados) > 0) {
        foreach ($resultados as $item):
          $link = $item['tipo'] == 'filme' ? "filme.php?id={$item['FilmeID']}" : "serie.php?id={$item['SerieID']}";
      ?>
          <a href="<?= $link ?>" class="content-item">
            <img src="<?= htmlspecialchars($item['Capa']) ?>" alt="<?= htmlspecialchars($item['Titulo']) ?>">
            <div class="content-overlay">
              <h3><?= htmlspecialchars($item['Titulo']) ?></h3>
              <p><?= date('Y', strtotime($item['Data_Lancamento'])) ?></p>
              <span class="content-type"><?= $item['tipo'] == 'filme' ? 'Filme' : 'Série' ?></span>
            </div>
          </a>
      <?php
        endforeach;
      } else {
        echo "<p>Nenhum resultado encontrado.</p>";
      }
      ?>
    </div>
  <?php else: ?>
    <!-- Catálogo por gênero -->
    <?php foreach ($generos as $genero): ?>
      <h2><?= htmlspecialchars($genero['Nome_genero']) ?></h2>
      <div class="genre-row">
        <div class="grid-content">
          <?php
          // Filmes do gênero
          $stmt = $pdo->prepare("SELECT *, 'filme' as tipo FROM filmes WHERE GeneroID = ? LIMIT 6");
          $stmt->execute([$genero['GeneroID']]);
          $filmes = $stmt->fetchAll();
          
          // Séries do gênero
          $stmt = $pdo->prepare("SELECT *, 'serie' as tipo FROM series WHERE GeneroID = ? LIMIT 6");
          $stmt->execute([$genero['GeneroID']]);
          $series = $stmt->fetchAll();
          
          $conteudos = array_merge($filmes, $series);
          shuffle($conteudos); // Mistura filmes e séries
          
          if (count($conteudos) > 0) {
            foreach ($conteudos as $item):
              $link = $item['tipo'] == 'filme' ? "filme.php?id={$item['FilmeID']}" : "serie.php?id={$item['SerieID']}";
          ?>
              <a href="<?= $link ?>" class="content-item">
                <img src="<?= htmlspecialchars($item['Capa']) ?>" alt="<?= htmlspecialchars($item['Titulo']) ?>">
                <div class="content-overlay">
                  <h3><?= htmlspecialchars($item['Titulo']) ?></h3>
                  <p><?= date('Y', strtotime($item['Data_Lancamento'])) ?></p>
                  <span class="content-type"><?= $item['tipo'] == 'filme' ? 'Filme' : 'Série' ?></span>
                </div>
              </a>
          <?php
            endforeach;
          } else {
            echo "<p>Nenhum conteúdo nesta categoria.</p>";
          }
          ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script>
// Efeitos de hover estilo Netflix
document.querySelectorAll('.content-item').forEach(item => {
  item.addEventListener('mouseenter', function() {
    this.style.transform = 'scale(1.1)';
    this.style.zIndex = '10';
    this.style.transition = 'all 0.3s ease';
  });
  
  item.addEventListener('mouseleave', function() {
    this.style.transform = 'scale(1)';
    this.style.zIndex = '1';
  });
});
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>