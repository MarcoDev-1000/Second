<?php

require_once __DIR__ . "/conexao.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$id_usuario = intval($_SESSION['id_usuario']);
$sala = intval($_POST['sala']);
$titulo = trim($_POST['titulo'] ?? '');
$data_inicio = $_POST['data_inicio'];
$hora_inicio = $_POST['hora_inicio'];
$data_final = $_POST['data_final'];
$hora_final = $_POST['hora_final'];
$descricao = trim($_POST['descricao'] ?? 'Sem descrição');


$data_inicio_format = DateTime::createFromFormat('Y-m-d', $data_inicio);
$data_final_format = DateTime::createFromFormat('Y-m-d', $data_final);

if ($data_inicio_format && $data_inicio_format->format('Y-m-d') !== $data_inicio) {
    $msgErro = "Data Inicial inválida!";
    header("Location: index.php");
    exit;
}

if ($data_final_format && $data_final_format->format('Y-m-d') !== $data_final) {
    $msgErro = "Data Final inválida!";
    header("Location: index.php");
    exit;
}

$ini = new DateTime("$data_inicio $hora_inicio");
$fim = new DateTime("$data_final $hora_final");

$dateTime_ini = $ini->format("Y-m-d H:i");
$dateTime_fim = $fim->format("Y-m-d H:i");

$stmt_sala = $conn->prepare("SELECT id_sala FROM salas WHERE id_sala = ?");
$stmt_sala->bind_param('i', $sala);
$stmt_sala->execute();
$result = $stmt_sala->get_result();
if (!$row = $result->fetch_assoc()) {
    $msgErro = "Sala não encontrada";
    header("Location: index.php");
    exit;
}
$result->free();

$sql = "INSERT INTO agenda(id_usuario, id_sala, titulo_agenda, data_ini, data_fim, descricao)
        VALUES (?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iissss", $id_usuario, $sala, $titulo, $dateTime_ini, $dateTime_fim, $descricao);
if ($stmt->execute()) {
    $msgOk = "Agenda feita com sucesso!";
    header("Location: index.php");
    exit;
} else {
    $msgErro = "Não foi possível fazer o agendamento!";
    header("Location: index.php");
    exit;
}
