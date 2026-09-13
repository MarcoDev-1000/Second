<?php

require_once __DIR__ . "/conexao.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$id_usuario = intval($_SESSION['id_usuario']);
$sala = intval($_POST['sala']);
$titulo = trim($_POST['titulo'] ?? '');
$data_inicio = $_POST['data_inicio'];
$data_final = $_POST['data_final'];
$descricao = $_POST['descricao'] ?? '';

$data_inicio_format = DateTime::createFromFormat('Y-m-d', $data_inicio);
$data_final_format = DateTime::createFromFormat('Y-m-d', $data_final);

if ($data_inicio_format && $data_inicio_format->format('Y-m-d') !== $data_inicio) {
    return $erroMsg = "Data Inicial inválida!";
}

if ($data_final_format && $data_final_format->format('Y-m-d') !== $data_final) {
    return $erroMsg = "Data Final inválida!";
}

$sql = "INSERT INTO agenda(id_usuario, id_sala, titulo_agenda, data_ini, data_fim, descricao)
        VALUES (?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iissss", $id_usuario, $sala, $titulo, $data_inicio, $data_final, $descricao);
if ($stmt->execute()) {
    return $success = "Agenda feita com sucesso!";
} else {
    return $erroMsg = "Não foi possível fazer o agendamento!";
}
