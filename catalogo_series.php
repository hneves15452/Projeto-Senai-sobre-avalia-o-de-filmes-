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
  <title>Catálogo de Séries</title>
  <link rel="stylesheet" href="css/estilos.css" />
</head>
<body>

<h1>Catálogo de Séries</h1>

<?php foreach ($generos as $genero): ?>
  <h2><?= htmlspecialchars($genero['Nome_genero']) ?></h2>
  <div class="grid-series">
    <?php
      $stmt = $pdo->prepare("SELECT * FROM series WHERE GeneroID = ?");
      $stmt->execute([$genero['GeneroID']]);
      $series = $stmt->fetchAll();

      if (count($series) === 0) {
        echo "<p>Nenhuma série nessa categoria.</p>";
      } else {
        foreach ($series as $serie):
    ?>
      <div class="retangulo">
        <img src="<?= htmlspecialchars($serie['Capa']) ?>" alt="Capa da série <?= htmlspecialchars($serie['Titulo']) ?>" />
        <p><?= htmlspecialchars($serie['Titulo']) ?></p>
        <p><?= date('Y', strtotime($serie['Data_Lancamento'])) ?></p>
      </div>
    <?php
        endforeach;
      }
    ?>
  </div>
<?php endforeach; ?>

</body>
<?php include 'includes/footer.php';?>
</html>