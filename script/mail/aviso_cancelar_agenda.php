<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../conexao.php";

$email = $_SESSION['destinatario'];
$nome = $_SESSION['nome'] ?? 'Usuário';
$id_agenda = $_SESSION['id_agenda'];

$sql_agenda = "SELECT * FROM agenda WHERE id_agenda = ?";
$stmt_agenda = $conn->prepare($sql_agenda);
$stmt_agenda->bind_param("i", $id_agenda);
$stmt_agenda->execute();
$result = $stmt_agenda->get_result();
$agenda = $result->fetch_assoc();

function html(string $text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

require '../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {

    // Configuração do servidor SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $_ENV['MAIL_USERNAME'];
    $mail->Password   = $_ENV['MAIL_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Remetente
    $mail->setFrom(
        'secondfirjan@gmail.com',
        'Second Firjan'
    );

    // Destinatário
    $mail->addAddress(
        $email
    );

    // Conteúdo
    $mail->isHTML(true);

    $mail->Subject = 'Recuperação de senha';

    $mail->Body = "
    <!DOCTYPE html>
    <html lang='pt-br'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    </head>
    <body>
        <h1>Aviso de agenda cancelada</h1>
        <p>Olá, " . html($nome) . "!</p>
        <p>Informamos que uma de suas agendas foi cancelada</p>
        <p>Entre em contato com o seu administrador para saber mais</p> 
    </body>
    </html>
    ";

    $mail->send();
} catch (Exception $e) {
}
