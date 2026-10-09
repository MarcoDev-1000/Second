<?php

require_once __DIR__ . "/conexao.php";

$sql = "SELECT id_agenda, titulo_agenda, data_ini, data_fim FROM agenda";
$result = $conn->prepare($sql);
$result->execute();
$result = $result->get_result();
$eventos = [];
while ($row = $result->fetch_assoc()) {
    extract($row);

    $eventos[] = [
        'id' => $id_agenda,
        'title' => $titulo_agenda,
        'start' => $data_ini,
        'end' => $data_fim,
    ];
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($eventos, JSON_UNESCAPED_UNICODE);
