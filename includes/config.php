<?php


// Configuração do banco de dados (exemplo com PDO)
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$host = '127.0.0.1';
$db   = 'cinema'; // Nome do seu banco de dados
$user = 'root';           // Usuário do banco
$pass = '';               // Senha do banco
$charset = 'utf8mb4';

// DSN = Data Source Name
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Erros como exceções
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associativo
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use prepared statements reais
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('Erro ao conectar ao banco: ' . $e->getMessage());
}

// Você pode definir constantes globais, se quiser

