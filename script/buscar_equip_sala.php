<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/conexao.php';

header('Content-Type: application/json; charset=utf-8');

function responder(array $dados, int $codigo = 200): never
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

$id_sala = filter_input(INPUT_GET, 'id_sala', FILTER_VALIDATE_INT);

if (!$id_sala || $id_sala < 1) {
    responder(['sucesso' => false, 'mensagem' => 'Sala inválida.'], 400);
}

try {
    // Verifica se a sala existe.
    $stmt = $conn->prepare(
        'SELECT id_sala FROM salas WHERE id_sala = ?'
    );
    $stmt->bind_param('i', $id_sala);
    $stmt->execute();

    if (!$stmt->get_result()->fetch_assoc()) {
        responder(['sucesso' => false, 'mensagem' => 'Sala não encontrada.'], 404);
    }

    $sql = "SELECT
                e.id_equip,
                e.nome_equip,
                e.categ,
                e.espec,
                e.status_equip,
                se.quantidade
            FROM sala_equipamentos se
            INNER JOIN equipamentos e
                ON e.id_equip = se.id_equip
            WHERE se.id_sala = ?
            ORDER BY e.nome_equip ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id_sala);
    $stmt->execute();

    $result = $stmt->get_result();
    $relacionados = [];

    while ($linha = $result->fetch_assoc()) {
        $relacionados[] = $linha;
    }

    $sql = "SELECT e.id_equip, e.nome_equip, e.categ
            FROM equipamentos e
            WHERE e.status_equip = 1
              AND NOT EXISTS (
                  SELECT 1
                  FROM sala_equipamentos se
                  WHERE se.id_sala = ?
                    AND se.id_equip = e.id_equip
              )
            ORDER BY e.nome_equip ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id_sala);
    $stmt->execute();

    $result = $stmt->get_result();
    $disponiveis = [];

    while ($linha = $result->fetch_assoc()) {
        $disponiveis[] = $linha;
    }

    responder([
        'sucesso' => true,
        'relacionados' => $relacionados,
        'disponiveis' => $disponiveis
    ]);
} catch (mysqli_sql_exception $ex) {
    error_log('Erro ao buscar equipamentos da sala: ' . $ex->getMessage());
    responder(['sucesso' => false, 'mensagem' => 'Não foi possível carregar os equipamentos.'], 500);
}
