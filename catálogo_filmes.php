<?php
require 'includes/config.php'; // Sua conexão PDO
include 'includes/header.php';

// Busca todos os gêneros
$generos = $pdo->query("SELECT * FROM generos")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Catálogo de filmess</title>
  <link rel="stylesheet" href="css/estilos.css" />
</head>
<body>   

<h1>Catálogo de Filmes</h1>

<?php foreach ($generos as $genero): ?>
  <h2><?= htmlspecialchars($genero['Nome_genero']) ?></h2>
  <div class="grid-filmes">
    <?php
    $stmt = $pdo->prepare("SELECT * FROM filmes WHERE GeneroID = ?");
    $stmt->execute([$genero['GeneroID']]);
    $filmes = $stmt->fetchAll();

    if (count($filmes) === 0) {
      echo "<p>Nenhum filme nesta categoria.</p>";
    } else {
      foreach ($filmes as $filme):
        // Processamento seguro dos dados
        $filmeId = $filme['FilmID'] ?? $filme['FilmeID'] ?? $filme['ID'] ?? 0;
        $titulo = htmlspecialchars($filme['Titulo'] ?? 'Título não disponível');
        $ano = !empty($filme['Data_Lancamento']) ? date('Y', strtotime($filme['Data_Lancamento'])) : 'Ano desconhecido';
        
        // Tratamento especial para a capa
        $capa = trim($filme['Capa'] ?? '');
        $capa = str_replace('img/', '', $capa); // Remove img/ se existir
        $caminhoImagem = 'img/' . $capa; // Adiciona img/ apenas uma vez
    ?>
      <a href="filme.php?id=<?= $filmeId ?>" class="card-filme">
        <div class="retangulo">
          <?php if (!empty($capa) && file_exists($caminhoImagem)): ?>
            <img src="<?= $caminhoImagem ?>" 
                 alt="Capa de <?= $titulo ?>"
                 loading="lazy"
                 onerror="this.onerror=null;this.src='img/sem-imagem.jpg';">
          <?php else: ?>
            <div class="sem-capa">
              <span>Capa indisponível</span>
            </div>
          <?php endif; ?>
          <div class="info-filme">
            <h3><?= $titulo ?></h3>
            <span class="ano"><?= $ano ?></span>
          </div>
        </div>
      </a>
    <?php
      endforeach;
    }
    ?>
  </div>
<?php endforeach; ?>


<?php include 'includes/footer.php'; ?>
</body>
</html>

