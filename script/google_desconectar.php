
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/conexao.php";

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../pages/login/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Método não permitido.");
}
if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_google_disconnect']) ||
    !hash_equals(
        $_SESSION['csrf_google_disconnect'],
        $_POST['csrf_token']
    )
) {
    http_response_code(403);
    exit("Solicitação inválida. Atualize a página e tente novamente.");
}

$id_usuario = (int) $_SESSION['id_usuario'];
$sql = "SELECT access_token, refresh_token
        FROM google_contas
        WHERE id_usuario = ?
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$conta = $resultado->fetch_assoc();
$stmt->close();

$location = $_SESSION['index'];

if (!$conta) {
    header("Location: ../pages/{$location}/index.php?google=ja_desconectado");
    exit;
}
$revogacao_ok = false;
$token = !empty($conta['refresh_token'])
    ? $conta['refresh_token']
    : $conta['access_token'];

if (!empty($token)) {
    try {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
        $dotenv->safeLoad();
        $client = new Google\Client();
        $client->setClientId($_ENV['GOOGLE_CLIENT_ID']);
        $client->setClientSecret($_ENV['GOOGLE_CLIENT_SECRET']);
        $revogacao_ok = $client->revokeToken($token) !== false;
    } catch (Throwable $e) {
        error_log("Falha ao revogar autorização Google: " . $e->getMessage());
    }
}

$sql = "DELETE FROM google_contas WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$stmt->close();
unset($_SESSION['google_oauth_state']);

if ($revogacao_ok) {
    header("Location: ../pages/{$location}/index.php?google=desconectado");
} else {
    header("Location: ../pages/{$location}/index.php?google=desconectado_local");
}

exit;
