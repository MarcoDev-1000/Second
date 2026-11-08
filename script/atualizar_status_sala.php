<?php

require_once __DIR__ . "/conexao.php";
require_once __DIR__ . "/mail/aviso_cancelar_agenda.php";

$status_ativo = "Ativo";
$status_cancelado = "Cancelado";
$status_inativo = "Inativo";
$status_ocupado = "Ocupado";
$status_andamento = "Em andamento";

$sqlCancelarSala = "SELECT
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
                    WHERE s.status_sala = 'inativo'
                        AND a.data_ini > NOW()
                        AND a.status <> ?";

$stmtCancelarSala = $conn->prepare($sqlCancelarSala);
$stmtCancelarSala->bind_param("s", $status_cancelado);
$stmtCancelarSala->execute();

$result = $stmtCancelarSala->get_result();

while ($agenda = $result->fetch_assoc()) {

    $id_agenda = (int) $agenda['id_agenda'];
    $email = $agenda['email'];

    $sqlCancelarSalaUpdate = "UPDATE agenda
                              SET status = ?
                              WHERE id_agenda = ?
                                AND status <> ?
    ";

    $stmtCancelarSalaUpdate = $conn->prepare($sqlCancelarSalaUpdate);

    $stmtCancelarSalaUpdate->bind_param(
        "sis",
        $status_cancelado,
        $id_agenda,
        $status_cancelado
    );

    if ($stmtCancelarSalaUpdate->execute() && $stmtCancelarSalaUpdate->affected_rows > 0) {

        $enviado = enviarAvisoCancelamento(
            $agenda['email'],
            $agenda['nome']
        );
    }

    $stmtCancelarSalaUpdate->close();
}

$stmtCancelarSala->close();

$sqlSalaUpdate = "UPDATE salas s
                 SET s.status_sala = CASE
                 WHEN EXISTS (
                    SELECT 1
                    FROM agenda a
                    WHERE a.id_sala = s.id_sala
                        AND a.status = 'Em andamento'
                    )
                    THEN 'Ocupado'
                    ELSE 'Ativo'
                 END
                 WHERE s.status_sala IN ('Ocupado', 'Ativo');";

$conn->query($sqlSalaUpdate);
