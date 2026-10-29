
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../../vendor/autoload.php";

function enviarAvisoNovoUsuario(
    string $email,
    string $nome,
    string $senha
): bool {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->Timeout = 10;
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->setFrom(
            'secondfirjan@gmail.com',
            'Second Firjan'
        );

        $mail->addAddress($email, $nome);

        $nomeSeguro = htmlspecialchars(
            $nome,
            ENT_QUOTES,
            'UTF-8'
        );

        $emailSeguro = htmlspecialchars(
            $email,
            ENT_QUOTES,
            'UTF-8'
        );

        $senhaSegura = htmlspecialchars(
            $senha,
            ENT_QUOTES,
            'UTF-8'
        );

        $mail->isHTML(true);

        $mail->Subject = 'Bem-vindo ao Second! Seu acesso foi criado';

        $mail->Body = "
            <!DOCTYPE html>
            <html lang='pt-br'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Bem-vindo ao Second</title>
            </head>

            <body style='
                margin: 0;
                padding: 0;
                background-color: #f2f5f9;
                font-family: Arial, Helvetica, sans-serif;
                color: #333333;
            '>

                <table
                    role='presentation'
                    width='100%'
                    cellspacing='0'
                    cellpadding='0'
                    border='0'
                    style='
                        background-color: #f2f5f9;
                        padding: 30px 12px;
                    '
                >
                    <tr>
                        <td align='center'>

                            <table
                                role='presentation'
                                width='600'
                                cellspacing='0'
                                cellpadding='0'
                                border='0'
                                style='
                                    max-width: 600px;
                                    width: 100%;
                                    background-color: #ffffff;
                                    border-radius: 10px;
                                    overflow: hidden;
                                '
                            >

                                <!-- Cabeçalho -->
                                <tr>
                                    <td style='
                                        background-color: #5301d8;
                                        padding: 28px 24px;
                                        text-align: center;
                                    '>
                                        <h1 style='
                                            margin: 0;
                                            color: #ffffff;
                                            font-size: 28px;
                                            letter-spacing: 1px;
                                        '>
                                            SECOND
                                        </h1>

                                        <p style='
                                            margin: 8px 0 0;
                                            color: #eaf4ff;
                                            font-size: 14px;
                                        '>
                                            Sistema de agendamento de salas e laboratórios
                                        </p>
                                    </td>
                                </tr>

                                <!-- Conteúdo -->
                                <tr>
                                    <td style='
                                        padding: 32px 28px;
                                        line-height: 1.6;
                                    '>

                                        <h2 style='
                                            margin-top: 0;
                                            color: #5301d8;
                                            font-size: 24px;
                                        '>
                                            Seja bem-vindo(a)!
                                        </h2>

                                        <p>
                                            Olá, <strong>{$nomeSeguro}</strong>!
                                        </p>

                                        <p>
                                            Sua conta foi cadastrada com sucesso
                                            no <strong>Second</strong>, o sistema
                                            de agendamento de salas e laboratórios
                                            do SENAI.
                                        </p>

                                        <p>
                                            Agora você pode acessar a plataforma
                                            e utilizar os recursos disponíveis
                                            para sua conta.
                                        </p>

                                        <!-- Dados de acesso -->
                                        <table
                                            role='presentation'
                                            width='100%'
                                            cellspacing='0'
                                            cellpadding='0'
                                            border='0'
                                            style='
                                                background-color: #f2f7fc;
                                                border: 1px solid #d8e7f5;
                                                border-radius: 8px;
                                                margin: 24px 0;
                                            '
                                        >
                                            <tr>
                                                <td style='padding: 20px;'>

                                                    <h3 style='
                                                        margin: 0 0 16px;
                                                        color: #5301d8;
                                                        font-size: 18px;
                                                    '>
                                                        Seus dados de acesso
                                                    </h3>

                                                    <p style='margin: 8px 0;'>
                                                        <strong>E-mail:</strong>
                                                        {$emailSeguro}
                                                    </p>

                                                    <p style='
                                                        margin: 8px 0;
                                                        overflow-wrap: anywhere;
                                                    '>
                                                        <strong>Senha:</strong>
                                                        {$senhaSegura}
                                                    </p>

                                                </td>
                                            </tr>
                                        </table>

                                        <p>
                                            Para começar, acesse a plataforma
                                            pelo botão abaixo:
                                        </p>

                                        <!-- Botão -->
                                        <table
                                            role='presentation'
                                            cellspacing='0'
                                            cellpadding='0'
                                            border='0'
                                            align='center'
                                            style='margin: 28px auto;'
                                        >
                                            <tr>
                                                <td
                                                    align='center'
                                                    bgcolor='#005ca9'
                                                    style='border-radius: 6px;'
                                                >
                                                    <a
                                                        href='https://purplechairsenai.gt.tc'
                                                        target='_blank'
                                                        style='
                                                            display: inline-block;
                                                            padding: 14px 28px;
                                                            color: #ffffff;
                                                            text-decoration: none;
                                                            font-size: 16px;
                                                            font-weight: bold;
                                                            border-radius: 6px;
                                                        '
                                                    >
                                                        Acessar o Second
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>

                                        <p style='
                                            font-size: 13px;
                                            color: #666666;
                                        '>
                                            Caso tenha dificuldades para acessar
                                            sua conta, entre em contato com o
                                            administrador do sistema.
                                        </p>

                                        <p>
                                            Estamos felizes em ter você conosco!
                                        </p>

                                        <p style='margin-bottom: 0;'>
                                            Atenciosamente,<br>
                                            <strong>Equipe Second</strong><br>
                                            SENAI
                                        </p>

                                    </td>
                                </tr>

                                <!-- Rodapé -->
                                <tr>
                                    <td style='
                                        background-color: #eaf0f6;
                                        padding: 18px 24px;
                                        text-align: center;
                                        color: #6b7280;
                                        font-size: 12px;
                                        line-height: 1.5;
                                    '>
                                        Este é um e-mail automático.
                                        Por favor, não responda diretamente
                                        a esta mensagem.
                                        <br><br>
                                        Second — Sistema de agendamento
                                        de salas e laboratórios.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        ";

        $mail->AltBody =
            "Olá, {$nome}!\n\n" .
            "Sua conta foi cadastrada com sucesso no Second, " .
            "o sistema de agendamento de salas e laboratórios do SENAI.\n\n" .
            "Seus dados de acesso:\n" .
            "E-mail: {$email}\n" .
            "Senha: {$senha}\n\n" .
            "Acesse o sistema pelo endereço:\n" .
            "https://purplechairsenai.gt.tc\n\n" .
            "Caso tenha dificuldades, entre em contato com o administrador.\n\n" .
            "Atenciosamente,\n" .
            "Equipe Second - SENAI";

        $mail->SMTPDebug = 0;

        $mail->send();

        return true;
    } catch (Exception $e) {

        error_log(
            'Falha ao enviar aviso de novo usuário: ' .
                $mail->ErrorInfo
        );

        return false;
    }
}
