<?php

session_start();

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/conexao.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();

if (!isset($_SESSION['id_usuario'])) {
    die("Usuário não está logado.");
}

if (!isset($_GET['state'], $_SESSION['google_oauth_state']) || !hash_equals($_SESSION['google_oauth_state'], $_GET['state'])) {
    unset($_SESSION['google_oauth_state']);
    http_response_code(403);
    exit("Solicitação de autorização inválida.");
}

unset($_SESSION['google_oauth_state']);

if (!isset($_GET['code'])) {
    die("Código de autorização não recebido.");
}

$id_usuario = $_SESSION['id_usuario'];

$client = new Google\Client();

$client->setClientId($_ENV['GOOGLE_CLIENT_ID']);
$client->setClientSecret($_ENV['GOOGLE_CLIENT_SECRET']);
$client->setRedirectUri($_ENV['GOOGLE_REDIRECT_URI']);

$client->addScope('https://www.googleapis.com/auth/calendar.events');

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    die("Erro ao obter autorização do Google.");
}

$access_token = $token['access_token'];
$refresh_token = $token['refresh_token'] ?? null;

$expira_em = date(
    'Y-m-d H:i:s',
    time() + $token['expires_in']
);

$sql = "SELECT id_google, refresh_token
        FROM google_contas
        WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$conta = $resultado->fetch_assoc();
$stmt->close();

if ($conta) {
    if ($refresh_token === null) {
        $refresh_token = $conta['refresh_token'];
    }

    $sql = "UPDATE google_contas
            SET access_token = ?,
                refresh_token = ?,
                expira_em = ?
            WHERE id_google = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $access_token, $refresh_token, $expira_em, $conta['id_google']);
    $stmt->execute();
    $stmt->close();
} else {
    $sql = "INSERT INTO google_contas(id_usuario, access_token, refresh_token, expira_em)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $id_usuario, $access_token, $refresh_token, $expira_em);
    $stmt->execute();
    $stmt->close();
}

header("Location: ../pages/user/index.php?google=conectado");
exit;
