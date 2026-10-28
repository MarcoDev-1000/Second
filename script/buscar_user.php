<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/conexao.php';

$sql = "SELECT u.nome, s.nome_set, u.adm_permissao, u.status FROM usuarios u
        INNER JOIN setores s
        ON s.id_setor = u.id_setor
        WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['id_usuario']);
$stmt->execute();
$result = $stmt->get_result();
if (!$u = $result->fetch_assoc()) {
    header("Location: ../login/login.php?erro=entrar");
    exit;
}
if ((int)$u['status'] === 0) {
    header("Location: ../login/login.php?erro=status_conta");
    exit;
}
$_SESSION['nome'] = $u['nome'] ?? 'Usuário';
$_SESSION['nome_set'] = $u['nome_set']  ?? 'Não definido';
$_SESSION['adm_permissao'] = $u['adm_permissao']  ?? 0;
