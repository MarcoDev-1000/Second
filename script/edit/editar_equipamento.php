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
        redirecionarComMensagem("equipamentos", "erro", 'id_erro');
    }

    try {
        $stmtUpdate = null;

        $nome = trim($_POST['nome'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $especificacoes = trim($_POST['especificacoes'] ?? '');
        $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);

        if ($nome === '' || $categoria === '' || !in_array($status, [0, 1], true)) {
            redirecionarComMensagem("equipamentos", "erro", 'camp_equip');
        }

        $stmtUpdate = $conn->prepare('UPDATE equipamentos SET nome_equip = ?, categ = ?, espec = ?, status_equip = ? WHERE id_equip = ?');
        $stmtUpdate->bind_param('sssii', $nome, $categoria, $especificacoes, $status, $id);
        if (!$stmtUpdate || !$stmtUpdate->execute()) {
            error_log('Falha ao atualizar registro: ' . ($stmtUpdate ? $stmtUpdate->error : $conn->error));
            redirecionarComMensagem("equipamentos", "erro", 'edit_save');
        }

        redirecionarComMensagem("equipamentos", 'sucesso', 'edit');
    } catch (mysqli_sql_exception $ex) {
        error_log('Erro SQL ao atualizar registro: ' . $ex->getMessage());
        redirecionarComMensagem("equipamentos", 'erro', 'edit_bd');
    }
}
