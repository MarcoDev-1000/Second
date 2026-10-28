
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../../vendor/autoload.php";

function enviarAvisoNovoUsuario(string $email, string $nome, string $senha): bool
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->Timeout = 5;

        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->setFrom(
            'secondfirjan@gmail.com',
            'Second Firjan'
        );

        $mail->addAddress($email);

        $nomeSeguro = htmlspecialchars(
            $nome,
            ENT_QUOTES,
            'UTF-8'
        );

        $mail->isHTML(true);
        $mail->Subject = 'Novo cadastro na nossa plataforma de agendamentos';

        $mail->Body = "
            <!DOCTYPE html>
            <html lang='pt-br'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            </head>
            <body>
                <h1>Aviso de cadastro no nosso sistema de agendamentos</h1>
                <p>Olá, {$nomeSeguro}!</p>
                <p>Informamos que você foi cadastrado no Sistema de agendamento de salas e laboratórios Senai.</p>
                <p>Seu acesso é:</p>
                <h2>Email: {$email}</h2>
                <h3>Senha: {$senha}</h3>
                <p><a href='https://purplechairsenai.gt.tc'>Clique aqui</a> para acessar o sistema</p>
                <p>Entre em contato com o nosso email para mais informações.</p>
            </body>
            </html>
        ";

        $mail->AltBody =
            "Olá, {$nome}!\n\n" .
            "Sua agenda foi cancelada porque a sala reservada está inativa.\n" .
            "Entre em contato com o administrador para obter mais informações.";

        $mail->SMTPDebug = 0;
        $mail->send();

        return true;
    } catch (Exception $e) {
        error_log('Falha ao enviar aviso de cancelamento: ' . $mail->ErrorInfo);

        return false;
    }
}
