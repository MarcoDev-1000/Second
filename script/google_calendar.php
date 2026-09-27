<?php

require_once __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();

function obterGoogleCalendar($conn, $id_usuario)
{
    $sql_google = "SELECT
                        id_google,
                        access_token,
                        refresh_token,
                        expira_em
                   FROM google_contas
                   WHERE id_usuario = ?";

    $stmt_google = $conn->prepare($sql_google);
    $stmt_google->bind_param("i", $id_usuario);

    $stmt_google->execute();
    $resultado_google = $stmt_google->get_result();
    $google = $resultado_google->fetch_assoc();
    $stmt_google->close();
    if (!$google) {
        return false;
    }
    $client = new Google\Client();
    $client->setClientId($_ENV['GOOGLE_CLIENT_ID']);
    $client->setClientSecret($_ENV['GOOGLE_CLIENT_SECRET']);
    $client->setRedirectUri($_ENV['GOOGLE_REDIRECT_URI']);
    $client->addScope('https://www.googleapis.com/auth/calendar.events');
    $client->setAccessToken([
        'access_token' => $google['access_token'],
        'refresh_token' => $google['refresh_token'],
        'expires_at' => strtotime($google['expira_em'])
    ]);

    if ($client->isAccessTokenExpired()) {

        $newToken = $client->fetchAccessTokenWithRefreshToken($google['refresh_token']);

        if (isset($newToken['error'])) {
            return false;
        }

        $access_token = $newToken['access_token'];
        $expires_in = $newToken['expires_in'] ?? 3600;
        $expira_em = date(
            'Y-m-d H:i:s',
            time() + $expires_in
        );

        $sql_update_google = "UPDATE google_contas
                              SET access_token = ?,
                                  expira_em = ?
                              WHERE id_google = ?";
        $stmt_update_google = $conn->prepare($sql_update_google);
        $stmt_update_google->bind_param("ssi", $access_token, $expira_em, $google['id_google']);
        $stmt_update_google->execute();
        $stmt_update_google->close();
        $client->setAccessToken($newToken);
    }
    $service = new Google\Service\Calendar(
        $client
    );
    return $service;
}
