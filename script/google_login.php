
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../pages/login/login.php");
    exit;
}

$client = new Google\Client();
$client->setClientId($_ENV['GOOGLE_CLIENT_ID']);
$client->setClientSecret($_ENV['GOOGLE_CLIENT_SECRET']);
$client->setRedirectUri($_ENV['GOOGLE_REDIRECT_URI']);
$client->addScope('https://www.googleapis.com/auth/calendar.events');
$client->setAccessType('offline');
$client->setPrompt('consent');
$_SESSION['google_oauth_state'] = bin2hex(random_bytes(32));
$client->setState($_SESSION['google_oauth_state']);
$authUrl = $client->createAuthUrl();
header("Location: " . $authUrl);
exit;
