<?php

require_once __DIR__ . "/conexao.php";

$status_cancelado = 0;

$sqlUser = "SELECT u.id_usuario, s.status_set FROM usuarios u
            INNER JOIN setores s ON u.id_setor = s.id_setor
            WHERE s.status_set = ?";

$stmt = $conn->prepare($sqlUser);
$stmt->bind_param("s", $status_cancelado);
$stmt->execute();

$result = $stmt->get_result();

while ($usuario = $result->fetch_assoc()) {

    $id_usuario = (int)$usuario['id_usuario'];

    $sqlUpdate = "
        UPDATE usuarios
        SET status = ?
        WHERE id_usuario = ?
          AND status <> ?
    ";

    $stmtUpdate = $conn->prepare($sqlUpdate);

    $stmtUpdate->bind_param(
        "sis",
        $status_cancelado,
        $id_usuario,
        $status_cancelado
    );

    if ($stmtUpdate->execute() && $stmtUpdate->affected_rows > 0) {
        error_log("Usuário com ID: $id_usuario teve o status atualizado para 'Cancelado'.");
    } else {
        error_log("Falha ao atualizar o status do usuário com ID $id_usuario: " . $stmtUpdate->error);
    }

    $stmtUpdate->close();
}

$stmt->close();
