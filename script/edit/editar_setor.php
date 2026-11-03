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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'editar') {

    if (!hash_equals($_SESSION['csrf_gerenciar'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Token de segurança inválido. Atualize a página e tente novamente.');
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        redirecionarComMensagem("setores", "erro", 'id_erro');
    }

    try {
        $stmtUpdate = null;

        $nome = trim($_POST['nome'] ?? '');
        $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);

        if ($nome === '' || !in_array($status, [0, 1], true)) {
            redirecionarComMensagem("setores", "erro", 'camp_setor');
        }

        $stmtUpdate = $conn->prepare('UPDATE setores SET nome_set = ?, status_set = ? WHERE id_setor = ?');
        $stmtUpdate->bind_param('sii', $nome, $status, $id);
        if (!$stmtUpdate || !$stmtUpdate->execute()) {
            error_log('Falha ao atualizar registro: ' . ($stmtUpdate ? $stmtUpdate->error : $conn->error));
            redirecionarComMensagem("setores", "erro", 'edit_save');
        }

        redirecionarComMensagem("setores", 'sucesso', 'edit');
    } catch (mysqli_sql_exception $ex) {

        error_log('Erro SQL ao atualizar registro: ' . $ex->getMessage());
        redirecionarComMensagem("setores", 'erro', 'edit_bd');
    }
}
