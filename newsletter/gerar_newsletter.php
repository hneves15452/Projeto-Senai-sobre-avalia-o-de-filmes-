<?php
require '../includes/config.php';        // Conexão com o banco
require 'template_newsletter.php';       // Função renderNewsletter()

$usuarioId = 1; // ID de teste

// 🎯 Buscar dados do usuário
$stmt = $pdo->prepare("SELECT * FROM cadastro_usuario WHERE UsuarioID = ?");
$stmt->execute([$usuarioId]);
$usuario = $stmt->fetch();

// 🎯 Buscar gêneros favoritos
$stmt = $pdo->prepare("SELECT GeneroID FROM usuario_generos WHERE UsuarioID = ?");
$stmt->execute([$usuarioId]);
$generosFavoritos = $stmt->fetchAll(PDO::FETCH_COLUMN);

// 🔥 Montar favoritos por gênero
$favoritos = [];

foreach ($generosFavoritos as $generoId) {
  // Buscar nome do gênero
  $stmt = $pdo->prepare("SELECT Nome_genero FROM generos WHERE GeneroID = ?");
  $stmt->execute([$generoId]);
  $nomeGenero = $stmt->fetchColumn();

  $favoritos[$nomeGenero] = [];

  // Buscar filmes do gênero
  $stmt = $pdo->prepare("SELECT * FROM filmes WHERE GeneroID = ? ORDER BY Data_Lancamento DESC LIMIT 2");
  $stmt->execute([$generoId]);
  $filmes = $stmt->fetchAll();

  foreach ($filmes as $filme) {
    $favoritos[$nomeGenero][] = [
      'tipo' => 'filme',
      'titulo' => $filme['Titulo'],
      'ano' => date('Y', strtotime($filme['Data_Lancamento'])),
      'avaliacao' => isset($filme['Nota']) ? $filme['Nota'] : 0,
      'link' => 'filmes.php?id=' . $filme['FilmeID']
    ];
  }

  // Buscar séries do gênero
  $stmt = $pdo->prepare("SELECT * FROM series WHERE GeneroID = ? ORDER BY Data_Lancamento DESC LIMIT 2");
  $stmt->execute([$generoId]);
  $series = $stmt->fetchAll();

  foreach ($series as $serie) {
    $favoritos[$nomeGenero][] = [
      'tipo' => 'serie',
      'titulo' => $serie['Titulo'],
      'ano' => date('Y', strtotime($serie['Data_Lancamento'])),
      'avaliacao' => isset($serie['Nota']) ? $serie['Nota'] : 0,
      'link' => 'series.php?id=' . $serie['SerieID']
    ];
  }
}

// 🔥 Novidades quentes
$novidades = [];
$stmt = $pdo->query("SELECT * FROM series ORDER BY Data_Lancamento DESC LIMIT 1");
$nova = $stmt->fetch();
if ($nova) {
  $novidades[] = [
    'tipo' => 'serie',
    'titulo' => $nova['Titulo'],
    'ano' => date('Y', strtotime($nova['Data_Lancamento'])),
    'avaliacao' => isset($nova['Nota']) ? $nova['Nota'] : 0,
    'descricao' => 'Estreia da semana que já está dando o que falar!',
    'capa' => $nova['Capa'],
    'link' => 'series.php?id=' . $nova['SerieID']
  ];
}

// 🎞️ Clássico esquecido
$stmt = $pdo->query("SELECT * FROM filmes ORDER BY Data_Lancamento ASC LIMIT 1");
$antigo = $stmt->fetch();
$classico = [
  'titulo' => $antigo['Titulo'],
  'descricao' => 'Um clássico que merece ser revisto!',
  'capa' => $antigo['Capa'],
  'link' => 'filmes.php?id=' . $antigo['FilmeID']
];

// 📊 Top da Semana (por nota)
$stmt = $pdo->query("
  SELECT Titulo, Nota FROM (
    SELECT Titulo, Nota FROM filmes
    UNION ALL
    SELECT Titulo, Nota FROM series
  ) AS todos
  ORDER BY Nota DESC
  LIMIT 5
");

$topSemana = [];
while ($row = $stmt->fetch()) {
  $topSemana[] = [
    'titulo' => $row['Titulo'],
    'avaliacao' => $row['Nota']
  ];
}

// 🎁 Surpresa fora da bolha
$stmt = $pdo->query("SELECT * FROM filmes ORDER BY RAND() LIMIT 1");
$aleatorio = $stmt->fetch();
$surpresa = [
  'titulo' => $aleatorio['Titulo'],
  'link' => 'filmes.php?id=' . $aleatorio['FilmeID']
];

// 💌 Gerar conteúdo HTML da newsletter via função
$conteudoHTML = renderNewsletter($usuario, $novidades, $favoritos, $classico, $topSemana, $surpresa);

// ✉️ Enviar e-mail
$to = $usuario['Email']; // ou email de teste
$subject = "🍿 Sua newsletter semanal chegou!";
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: Seu Catálogo <no-reply@seusite.com>\r\n";

$mail_enviado = mail($to, $subject, $conteudoHTML, $headers);

echo $mail_enviado
  ? "✅ Newsletter enviada com sucesso para " . htmlspecialchars($to)
  : "❌ Erro ao enviar a newsletter.";
