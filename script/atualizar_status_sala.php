<?php

require_once __DIR__ . '/conexao.php';

$status_agenda = [
    1 => "Agendado",
    2 => "Em andamento",
    3 => "Concluido",
    4 => "Cancelado",
];

$sqlSala = "SELECT a.id_agenda, s.status_sala, u.email
                FROM agenda a
                INNER JOIN salas s
                ON a.id_sala = s.id_sala
                INNER JOIN usuarios u
                ON u.id_usuario = a.id_usuario
                WHERE status_sala = 0";
$result = $conn->query($sqlSala);

if ($result->num_rows > 0) {
    $sala = $result->fetch_assoc();
    extract($sala);
    $result->free();

    if ((int)$status_sala == 0) {
        $UpAgenda = "UPDATE agenda
                     SET status = ?
                     WHERE id_agenda = ?";
        $stmtUp = $conn->prepare($UpAgenda);
        $stmtUp->bind_param("si", $status_agenda[4], $id_agenda);
        if ($stmtUp->execute()) {
            $_SESSION['destinatario'] = $email;
            $_SESSION['id_agenda'] = $id_agenda;
            require_once __DIR__ . "/mail/aviso_cancelar_agenda.php";
        }
    }
}
