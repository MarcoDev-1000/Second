<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../conexao.php';

function redirecionarComMensagem(string $tipo, string $status, string $mensagem): never
{
    header('Location: ../../pages/adm/registros.php?tipo=' . rawurlencode($tipo) . '&' . $status . '=' . rawurlencode($mensagem));
    exit;
}

$statusPermitidos = ['Ativo', 'Inativo', 'Manutenção'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'editar') {

    if (!hash_equals($_SESSION['csrf_gerenciar'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Token de segurança inválido. Atualize a página e tente novamente.');
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        redirecionarComMensagem("salas", "erro", 'id_erro');
    }

    try {
        $stmtUpdate = null;

        $nome = trim($_POST['nome'] ?? '');
        $numero = (int)trim($_POST['numero'] ?? 0);
        $andar = (int)trim($_POST['andar'] ?? 0);
        $capacidade = filter_input(INPUT_POST, 'capacidade', FILTER_VALIDATE_INT);
        $descricao = trim($_POST['descricao'] ?? '');
        $status = trim($_POST['status'] ?? 'Ativo');

        if (!in_array($status, $statusPermitidos, true)) {
            $status = 'Ativo';
        }

        if ($nome === '' || $numero === 0 || $andar < 0 || $capacidade === false || $capacidade === null || $capacidade < 0 || !in_array($status, ['Ativo', 'Inativo', 'Manutenção'], true)) {
            redirecionarComMensagem("salas", "erro", 'camp_sala');
        }
        $stmtUpdate = $conn->prepare('UPDATE salas SET nome_sala = ?, numero = ?, andar = ?, capacidade = ?, descricao = ?, status_sala = ? WHERE id_sala = ?');
        $stmtUpdate->bind_param('siiissi', $nome, $numero, $andar, $capacidade, $descricao, $status, $id);
        if (!$stmtUpdate || !$stmtUpdate->execute()) {
            error_log('Falha ao atualizar registro: ' . ($stmtUpdate ? $stmtUpdate->error : $conn->error));
            redirecionarComMensagem("salas", "erro", 'edit_save');
        }

        redirecionarComMensagem("salas", 'sucesso', 'edit');
    } catch (mysqli_sql_exception $ex) {

        error_log('Erro SQL ao atualizar registro: ' . $ex->getMessage());
        redirecionarComMensagem("salas", 'erro', 'edit_bd');
    }
}
