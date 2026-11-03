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
    if (!$id || $id < 1 || $id === $_SESSION['id_usuario']) {
        redirecionarComMensagem("usuarios", "erro", 'id_erro');
    }

    try {
        $stmtUpdate = null;

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $tel = trim($_POST['tel'] ?? '');
        $idSetor = filter_input(INPUT_POST, 'id_setor', FILTER_VALIDATE_INT);
        $adm = filter_input(INPUT_POST, 'adm_permissao', FILTER_VALIDATE_INT);
        $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);
        if (
            $nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !$idSetor || !in_array($adm, [0, 1], true) ||
            !in_array($status, [0, 1], true)
        ) {

            redirecionarComMensagem("usuarios", "erro", 'camp_usuario');
        }
        $stmtUpdate = $conn->prepare('UPDATE usuarios SET nome = ?, email = ?, tel = ?, id_setor = ?, adm_permissao = ?, status = ? WHERE id_usuario = ?');
        $stmtUpdate->bind_param('sssiiii', $nome, $email, $tel, $idSetor, $adm, $status, $id);
        if (!$stmtUpdate || !$stmtUpdate->execute()) {
            error_log('Falha ao atualizar registro: ' . ($stmtUpdate ? $stmtUpdate->error : $conn->error));
            redirecionarComMensagem("usuarios", "erro", 'edit_save');
        }

        redirecionarComMensagem("usuarios", 'sucesso', 'edit');
    } catch (mysqli_sql_exception $ex) {

        error_log('Erro SQL ao atualizar registro: ' . $ex->getMessage());
        redirecionarComMensagem("usuarios", 'erro', 'edit_bd');
    }
}
