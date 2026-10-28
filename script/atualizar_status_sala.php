<?php

require_once __DIR__ . "/conexao.php";
require_once __DIR__ . "/mail/aviso_cancelar_agenda.php";

$status_cancelado = "Cancelado";

$sqlSala = "
    SELECT
        a.id_agenda,
        a.data_ini,
        a.data_fim,
        s.status_sala,
        u.email
    FROM agenda a
    INNER JOIN salas s
        ON a.id_sala = s.id_sala
    INNER JOIN usuarios u
        ON u.id_usuario = a.id_usuario
    WHERE s.status_sala = 0
      AND a.data_ini > NOW()
      AND a.status <> ?
";

$stmt = $conn->prepare($sqlSala);
$stmt->bind_param("s", $status_cancelado);
$stmt->execute();

$result = $stmt->get_result();

while ($agenda = $result->fetch_assoc()) {

    $id_agenda = (int) $agenda['id_agenda'];
    $email = $agenda['email'];

    $sqlUpdate = "
        UPDATE agenda
        SET status = ?
        WHERE id_agenda = ?
          AND status <> ?
    ";

    $stmtUpdate = $conn->prepare($sqlUpdate);

    $stmtUpdate->bind_param(
        "sis",
        $status_cancelado,
        $id_agenda,
        $status_cancelado
    );

    if ($stmtUpdate->execute() && $stmtUpdate->affected_rows > 0) {

        $enviado = enviarAvisoCancelamento(
            $agenda['email'],
            $agenda['nome']
        );
    }

    $stmtUpdate->close();
}

$stmt->close();
