<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once __DIR__ . "/conexao.php";
require_once __DIR__ . "/google_calendar.php";

$id_usuario = intval($_SESSION['id_usuario']);
$sala = intval($_POST['sala'] ?? 0);
$titulo = trim($_POST['titulo'] ?? '');
$data_inicio = $_POST['data_inicio'] ?? '';
$hora_inicio = $_POST['hora_inicio'] ?? '';
$data_final = $_POST['data_final'] ?? '';
$hora_final = $_POST['hora_final'] ?? '';
$descricao = trim($_POST['descricao'] ?? 'Sem descrição');

function validarData(string $data)
{
    $data = trim($data);
    $dataFormatada = DateTime::createFromFormat('!Y-m-d', $data);
    if (!$dataFormatada) {
        return false;
    }
    $erros = DateTime::getLastErrors();
    if ($erros !== false && ($erros['warning_count'] > 0 || $erros['error_count'] > 0)) {
        return false;
    }
    return $dataFormatada->format('Y-m-d') === $data;
}

if (!validarData($data_inicio)) {
    header("Location: ../pages/user/index.php?erro=data_inicio");
    exit;
}
if (!validarData($data_final)) {
    header("Location: ../pages/user/index.php?erro=data_final");
    exit;
}

$ini = new DateTime("$data_inicio $hora_inicio", new DateTimeZone("America/Sao_paulo"));
$fim = new DateTime("$data_final $hora_final", new DateTimeZone("America/Sao_paulo"));
if ($fim <= $ini) {
    header("Location: ../pages/user/index.php?erro=horario");
    exit;
}

$dateTime_ini = $ini->format("Y-m-d H:i");
$dateTime_fim = $fim->format("Y-m-d H:i");

$stmt_sala = $conn->prepare(
    "SELECT id_sala, nome_sala, numero
     FROM salas
     WHERE id_sala = ?"
);
$stmt_sala->bind_param('i', $sala);
$stmt_sala->execute();
$result = $stmt_sala->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    $result->free();
    $stmt_sala->close();
    header("Location: ../pages/user/index.php?erro=sala");
    exit;
}

$nome_sala = $row['nome_sala'];
$numero_sala = $row['numero'];
$result->free();
$stmt_sala->close();
$sql = "INSERT INTO agenda(id_usuario,id_sala,titulo_agenda,data_ini,data_fim,descricao)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iissss", $id_usuario, $sala, $titulo, $dateTime_ini, $dateTime_fim, $descricao);

if (!$stmt->execute()) {
    $stmt->close();
    header("Location: ../pages/user/index.php?erro=agendamento");
    exit;
}

$id_agenda = $conn->insert_id;
$stmt->close();

$service = obterGoogleCalendar($conn, $id_usuario);
if (!$service) {
    header("Location: ../../script/google_login.php");
    exit;
    $sql_delete = "DELETE FROM agenda
                   WHERE id_agenda = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id_agenda);
    $stmt_delete->execute();
    $stmt_delete->close();
    header("Location: ../pages/user/index.php?erro=google_nao_conectado");
    exit;
}

$localizacao = $nome_sala;

if (!empty($numero_sala)) {
    $localizacao .= " - Sala " . $numero_sala;
}

$evento = new Google\Service\Calendar\Event();
$evento->setSummary($titulo);
$evento->setDescription($descricao);
$evento->setLocation($localizacao);
$inicio_evento = new Google\Service\Calendar\EventDateTime();
$inicio_evento->setDateTime($ini->format('Y-m-d\TH:i:sP'));
$inicio_evento->setTimeZone('America/Sao_Paulo');
$evento->setStart($inicio_evento);
$fim_evento = new Google\Service\Calendar\EventDateTime();
$fim_evento->setDateTime($fim->format('Y-m-d\TH:i:sP'));
$fim_evento->setTimeZone('America/Sao_Paulo');
$evento->setEnd($fim_evento);

try {

    $evento_criado = $service->events->insert(
        'primary',
        $evento
    );
} catch (Exception $e) {
    $sql_delete = "DELETE FROM agenda
                   WHERE id_agenda = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id_agenda);
    $stmt_delete->execute();
    $stmt_delete->close();
    header("Location: ../pages/user/index.php?erro=google_evento");
    exit;
}

$id_google_event = $evento_criado->getId();
$sql_update = "UPDATE agenda
               SET id_google_event = ?
               WHERE id_agenda = ?";
$stmt_update = $conn->prepare($sql_update);
$stmt_update->bind_param("si", $id_google_event, $id_agenda);
$stmt_update->execute();
$stmt_update->close();
header("Location: ../pages/user/index.php?sucesso=agenda_criada");
exit;
