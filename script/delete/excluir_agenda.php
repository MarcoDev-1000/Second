<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../pages/login.php");
    exit;
}

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../google_calendar.php";


$id_usuario = intval($_SESSION['id_usuario']);
$id_agenda = intval($_POST['id_agenda'] ?? $_GET['id'] ?? 0);

$location = $_SESSION['index'];

if ($id_agenda <= 0) {
    header("Location: ../../pages/{$location}/index.php?erro=id_invalido");
    exit;
}

$sql = "SELECT id_google_event
        FROM agenda
        WHERE id_agenda = ?
        AND id_usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_agenda, $id_usuario);
$stmt->execute();

$resultado = $stmt->get_result();
$agenda = $resultado->fetch_assoc();

$stmt->close();

if (!$agenda) {
    header("Location: ../../pages/{$location}/index.php?erro=sem_permissao");
    exit;
}

$id_google_event = $agenda['id_google_event'];

if (!empty($id_google_event)) {

    $service = obterGoogleCalendar($conn, $id_usuario);

    if (!$service) {
        header("Location: ../../pages/{$location}/index.php?erro=google_conexao");
        exit;
    }

    try {
        $service->events->delete(
            'primary',
            $id_google_event
        );
    } catch (Google\Service\Exception $e) {

        if ($e->getCode() !== 404) {
            header("Location: ../../pages/{$location}/index.php?erro=google_exclusao");
            exit;
        }
    }
}

$sql_delete = "DELETE FROM agenda
               WHERE id_agenda = ?
               AND id_usuario = ?";

$stmt_delete = $conn->prepare($sql_delete);
$stmt_delete->bind_param("ii", $id_agenda, $id_usuario);

if ($stmt_delete->execute() && $stmt_delete->affected_rows > 0) {
    $stmt_delete->close();

    header("Location: ../../pages/{$location}/index.php?sucesso=agenda_excluida");
    exit;
}

$stmt_delete->close();

header("Location: ../../pages/{$location}/index.php?erro=exclusao");
exit;
