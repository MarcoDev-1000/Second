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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['sucesso' => false, 'mensagem' => 'Método não permitido.'], 405);
}

$csrfSessao = $_SESSION['csrf_gerenciar'] ?? '';
$csrfEnviado = $_POST['csrf_token'] ?? '';

if (
    !is_string($csrfSessao) ||
    $csrfSessao === '' ||
    !is_string($csrfEnviado) ||
    !hash_equals($csrfSessao, $csrfEnviado)
) {
    responder(['sucesso' => false, 'mensagem' => 'Token de segurança inválido. Atualize a página.'], 403);
}

$acao = $_POST['acao'] ?? '';
$id_sala = filter_input(INPUT_POST, 'id_sala', FILTER_VALIDATE_INT);
$id_equip = filter_input(INPUT_POST, 'id_equip', FILTER_VALIDATE_INT);

if (!$id_sala || $id_sala < 1 || !$id_equip || $id_equip < 1) {
    responder(['sucesso' => false, 'mensagem' => 'Sala ou equipamento inválido.'], 400);
}

try {
    // Confere se a sala existe.
    $stmt = $conn->prepare('SELECT id_sala FROM salas WHERE id_sala = ?');
    $stmt->bind_param('i', $id_sala);
    $stmt->execute();

    if (!$stmt->get_result()->fetch_assoc()) {
        responder(['sucesso' => false, 'mensagem' => 'Sala não encontrada.'], 404);
    }

    // Confere se o equipamento existe.
    $stmt = $conn->prepare(
        'SELECT id_equip, status_equip FROM equipamentos WHERE id_equip = ?'
    );
    $stmt->bind_param('i', $id_equip);
    $stmt->execute();

    $equipamento = $stmt->get_result()->fetch_assoc();

    if (!$equipamento) {
        responder(['sucesso' => false, 'mensagem' => 'Equipamento não encontrado.'], 404);
    }

    if ($acao === 'adicionar') {

        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);

        if (!$quantidade || $quantidade < 1) {
            responder(['sucesso' => false, 'mensagem' => 'Informe uma quantidade válida.'], 400);
        }

        if ((int)$equipamento['status_equip'] !== 1) {
            responder(['sucesso' => false, 'mensagem' => 'Este equipamento está inativo.'], 400);
        }

        // Impede duplicidade do relacionamento.
        $stmt = $conn->prepare(
            'SELECT id_equip FROM sala_equipamentos
             WHERE id_sala = ? AND id_equip = ?'
        );
        $stmt->bind_param('ii', $id_sala, $id_equip);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            responder(['sucesso' => false, 'mensagem' => 'Este equipamento já está relacionado à sala. Edite a quantidade na lista.'], 409);
        }

        $stmt = $conn->prepare(
            'INSERT INTO sala_equipamentos (id_sala, id_equip, quantidade)
             VALUES (?, ?, ?)'
        );
        $stmt->bind_param('iii', $id_sala, $id_equip, $quantidade);
        $stmt->execute();

        responder(['sucesso' => true, 'mensagem' => 'Equipamento adicionado à sala.']);
    }

    if ($acao === 'editar') {

        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);

        if (!$quantidade || $quantidade < 1) {
            responder(['sucesso' => false, 'mensagem' => 'Informe uma quantidade válida.'], 400);
        }

        $stmt = $conn->prepare(
            'UPDATE sala_equipamentos
             SET quantidade = ?
             WHERE id_sala = ? AND id_equip = ?'
        );
        $stmt->bind_param('iii', $quantidade, $id_sala, $id_equip);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            // Diferencia quantidade igual da ausência de relacionamento.
            $stmt = $conn->prepare(
                'SELECT id_equip FROM sala_equipamentos
                 WHERE id_sala = ? AND id_equip = ?'
            );
            $stmt->bind_param('ii', $id_sala, $id_equip);
            $stmt->execute();

            if (!$stmt->get_result()->fetch_assoc()) {
                responder(['sucesso' => false, 'mensagem' => 'Esse equipamento não pertence a esta sala.'], 404);
            }
        }

        responder(['sucesso' => true, 'mensagem' => 'Quantidade atualizada.']);
    }

    if ($acao === 'remover') {

        $stmt = $conn->prepare(
            'DELETE FROM sala_equipamentos
             WHERE id_sala = ? AND id_equip = ?'
        );
        $stmt->bind_param('ii', $id_sala, $id_equip);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            responder(['sucesso' => false, 'mensagem' => 'Relacionamento não encontrado.'], 404);
        }

        responder(['sucesso' => true, 'mensagem' => 'Equipamento removido desta sala.']);
    }

    responder(['sucesso' => false, 'mensagem' => 'Ação inválida.'], 400);
} catch (mysqli_sql_exception $ex) {
    error_log('Erro ao gerenciar equipamento da sala: ' . $ex->getMessage());
    responder(['sucesso' => false, 'mensagem' => 'Não foi possível realizar a operação.'], 500);
}
