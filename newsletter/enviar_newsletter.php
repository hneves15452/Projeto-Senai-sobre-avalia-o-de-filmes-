<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../includes/config.php';
require '../includes/PHPMailer/src/Exception.php';
require '../includes/PHPMailer/src/PHPMailer.php';
require '../includes/PHPMailer/src/SMTP.php';
require 'template_newsletter.php';

// ✅ Carregar dados do usuário e conteúdo da newsletter
$usuarioId = 1;
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE UsuarioID = ?");
$stmt->execute([$usuarioId]);
$usuario = $stmt->fetch();

// ✨ aqui você inclui toda a lógica que gera:
// $novidades, $favoritos, $classico, $topSemana, $surpresa

$conteudoHTML = renderNewsletter($usuario, $novidades, $favoritos, $classico, $topSemana, $surpresa);

// 📬 Configurar PHPMailer
$mail = new PHPMailer(true);

try {
  // Configuração do servidor SMTP do Gmail
  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;
  $mail->Username   = 'seuemail@gmail.com';       // ✅ seu e-mail
  $mail->Password   = 'senhadeapp';               // ✅ sua senha de aplicativo
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = 587;

  // Remetente e destinatário
  $mail->setFrom('seuemail@gmail.com', 'Seu Catálogo');
  $mail->addAddress($usuario['Email'], $usuario['nome']);  // ou e-mail de teste

  // Conteúdo
  $mail->isHTML(true);
  $mail->Subject = '🍿 Sua newsletter semanal chegou!';
  $mail->Body    = $conteudoHTML;

  $mail->send();
  echo '✅ Newsletter enviada com sucesso!';
} catch (Exception $e) {
  echo "❌ Erro ao enviar: {$mail->ErrorInfo}";
}
