<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../conexao.php';

$location = $_SESSION['index'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_usuario'];
    $senha_atual = trim($_POST['senha_atual'] ?? '');
    $senha_nova = trim($_POST['senha_nova'] ?? '');
    $confirm_senha = trim($_POST['confirmar_senha'] ?? '');

    $_SESSION['edit_senha'] = [
        'senha-atual' => $senha_atual,
        'senha-nova' => $senha_nova,
    ];
    $sqlCheck = "SELECT senha FROM usuarios WHERE id_usuario = ?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $id_user);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();
    $senha = $result->fetch_assoc();

    if (password_verify($senha_nova, $senha['senha'])) {
        header("Location: ../../pages/{$location}/perfil.php?erro=senha_igual");
        exit;
    }

    if (!password_verify($senha_atual, $senha['senha'])) {
        header("Location: ../../pages/{$location}/perfil.php?erro=senha_original");
        exit;
    }

    if ($senha_nova != $confirm_senha) {
        header("Location: ../../pages/{$location}/perfil.php?erro=senha_diferente");
        exit;
    }

    $senhaHash = password_hash($senha_nova, PASSWORD_DEFAULT);

    $sql = "UPDATE usuarios SET senha = ? WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $senhaHash, $id_user);

    if ($stmt->execute()) {
        unset($_SESSION['edit_senha']);
        header("Location: ../../pages/{$location}/perfil.php?sucesso=senha_alterada");
        exit;
    } else {
        header("Location: ../../pages/{$location}/perfil.php?erro=senha_nao_alterada");
        exit;
    }
}
