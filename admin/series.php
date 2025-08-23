<?php

require '../includes/config.php';

if (!isset($_SESSION['AdminID'])) {
  header('Location: login.php');
  exit;
}

// CADASTRO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $titulo = $_POST['titulo'];
  $genero = $_POST['genero'];
  $data = $_POST['data'];
  $capa = null;

  if (!empty($_FILES['capa']['name'])) {
    $ext = pathinfo($_FILES['capa']['name'], PATHINFO_EXTENSION);
    $nomeArquivo = uniqid() . "." . $ext;
    $caminho = "../uploads/" . $nomeArquivo;

    if (move_uploaded_file($_FILES['capa']['tmp_name'], $caminho)) {
      $capa = $caminho;
    }
  }

  $stmt = $pdo->prepare("INSERT INTO series (Titulo, GeneroID, Data_Lancamento, Capa) VALUES (?, ?, ?, ?)");
  $stmt->execute([$titulo, $genero, $data, $capa]);
  echo "<p>Série cadastrada!</p>";
}

// LISTAR
$seriess = $pdo->query("SELECT s.*, g.Nome_genero FROM series s JOIN generos g ON s.GeneroID = g.GeneroID")->fetchAll();
$generos = $pdo->query("SELECT * FROM generos")->fetchAll();
?>

<h1>Sériess</h1>

<h2>Nova Série</h2>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="titulo" placeholder="Título" required><br>
  <select name="genero" required>
    <?php foreach ($generos as $g): ?>
      <option value="<?= $g['GeneroID'] ?>"><?= $g['Nome_genero'] ?></option>
    <?php endforeach; ?>
  </select><br>
  <input type="date" name="data" required><br>
  <input type="file" name="capa"><br>
  <button type="submit">Cadastrar</button>
</form>

<h2>Lista</h2>
<ul>
<?php foreach ($seriess as $s): ?>
  <li><?= htmlspecialchars($s['Titulo']) ?> - <?= htmlspecialchars($s['Nome_genero']) ?> - <?= $s['Data_Lancamento'] ?></li>
<?php endforeach; ?>
</ul>
