<?php
require 'includes/config.php';
include 'includes/header.php';
include 'includes/pesquisa.php';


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
  <title>index.html</title>
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <style>
    body {
  margin: 0;
  font-family: 'Helvetica Neue', sans-serif;
  background-color: #2b2b2c;
  color: #fff;
}

.catalogo-container {
  padding: 2rem;
}

h2 {
  margin: 1.5rem 0 1rem;
  font-size: 1.8rem;
  border-left: 4px solid#830707;
  padding-left: 1rem;
}

.grid-content, .genre-row .grid-content {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
  gap: 1rem;
}

.content-item {
  position: relative;
  overflow: hidden;
  border-radius: 8px;
  transition: transform 0.3s ease;
}

.content-item img {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 8px;
}

.content-overlay {
  position: absolute;
  bottom: 0;
  background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
  width: 100%;
  padding: 0.5rem;
  color: #fff;
}

.content-overlay h3 {
  font-size: 1rem;
  margin: 0;
}

.content-overlay p {
  font-size: 0.9rem;
  margin: 0.2rem 0;
}

.content-type {
  font-size: 0.8rem;
  background-color:#830707;
  padding: 0.2rem 0.5rem;
  border-radius: 4px;
}

.carousel-container {
  position: relative;
  overflow: hidden;
  margin-bottom: 2rem;
}
.carousel-container {
  position: relative;
  overflow: hidden;
  margin-bottom: 2rem;
}

.carousel-track {
  display: flex;
  gap: 1rem;
  overflow-x: auto;
  scroll-behavior: smooth;
  padding: 1rem 0;
}

.carousel-track::-webkit-scrollbar {
  display: none;
}

.carousel-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background-color: rgba(0, 0, 0, 0.6);
  border: none;
  color: white;
  font-size: 2rem;
  padding: 0.5rem 1rem;
  cursor: pointer;
  z-index: 10;
  border-radius: 5px;
}

.carousel-btn.left {
  left: 10px;
}

.carousel-btn.right {
  right: 10px;
}

.content-item {
  flex: 0 0 auto;
  width: 200px;
}

  </style>
<div class="hero">
  <div class="hero-content">
  
  </div> 

<div class="catalogo-container">
  <?php if ($termo || $tag): ?>
    <!-- Resultados da pesquisa -->
    <h2>Resultados para "<?= htmlspecialchars($termo ?: $tag) ?>"</h2>
<div class="carousel-container">
  <button class="carousel-btn left">&#10094;</button>
  <div class="carousel-track">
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
  <button class="carousel-btn right">&#10095;</button>
</div>
  <?php else: ?>
    <!-- Catálogo por gênero -->
    <?php foreach ($generos as $genero): ?>
      <h2><?= htmlspecialchars($genero['Nome_genero']) ?></h2>
      <div class="genre-row">
        <div class="carousel-container">
         <div class="carousel-track">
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
document.querySelectorAll('.carousel-container').forEach(container => {
  const track = container.querySelector('.carousel-track');
  const btnLeft = container.querySelector('.carousel-btn.left');
  const btnRight = container.querySelector('.carousel-btn.right');

  btnLeft.addEventListener('click', () => {
    track.scrollBy({ left: -300, behavior: 'smooth' });
  });

  btnRight.addEventListener('click', () => {
    track.scrollBy({ left: 300, behavior: 'smooth' });
  });
});
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>