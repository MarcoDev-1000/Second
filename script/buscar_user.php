<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login.php?erro=entrar");
    exit;
}

$idUsuario = (int) $_SESSION['id_usuario'];

$sql = "SELECT
            u.nome,
            u.email,
            u.tel,
            u.foto_perfil,
            s.nome_set,
            u.adm_permissao,
            u.status
        FROM usuarios u
        INNER JOIN setores s
            ON s.id_setor = u.id_setor
        WHERE u.id_usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$result = $stmt->get_result();

if (!$u = $result->fetch_assoc()) {
    $stmt->close();

    header("Location: ../login/login.php?erro=entrar");
    exit;
}

$stmt->close();
if ((int) $u['status'] === 0) {
    header("Location: ../login/login.php?erro=status_conta");
    exit;
}

// Atualiza os dados do usuário na sessão.
$_SESSION['nome'] = $u['nome'] ?? 'Usuário';
$_SESSION['email'] = $u['email'] ?? '';
$_SESSION['tel'] = $u['tel'] ?? '';
$_SESSION['foto_perfil'] = $u['foto_perfil'] ?? null;
$_SESSION['nome_set'] = $u['nome_set'] ?? 'Não definido';
$_SESSION['adm_permissao'] = (int) ($u['adm_permissao'] ?? 0);
$_SESSION['status'] = (int) ($u['status'] ?? 0);
