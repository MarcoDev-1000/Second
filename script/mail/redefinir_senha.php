<?php

require_once __DIR__ . "/../conexao.php";

$nome = $_SESSION["nome"];
$email = $_SESSION["email"];

$codigo = random_int(100000, 999999);
$codigo_hash = password_hash($codigo, PASSWORD_DEFAULT);

$sql = "INSERT INTO recuperacao_senha(id_usuario, codigo_hash, expira_em)
                        VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))";
$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "is",
    $_SESSION['id_usuario'],
    $codigo_hash
);

$stmt->execute();

require '../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $_ENV['MAIL_USERNAME'];
    $mail->Password   = $_ENV['MAIL_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    $mail->setFrom(
        'secondfirjan@gmail.com',
        'Second Firjan'
    );

    $mail->addAddress(
        $email
    );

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
        <h2>Recuperação de senha</h2>
        <p>Olá, {$nome}!</p>
        <p>Seu código de recuperação é:</p>
        <h1>{$codigo}</h1>
        <p>Esse código é válido por 10 minutos.</p> 
    </body>
    </html>
    ";

    $mail->AltBody =
        "Olá, {$nome}!\n\n" .
        "Seu código de recuperação é: {$codigo}.\n" .
        "Ele é valido por 10 minutos";

    $mail->SMTPDebug = 0;
    $mail->send();
} catch (Exception $e) {

    header("Location: login.php?erro=email");
    exit;
}
