<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_usuario'];
    $nome = trim($_POST['nome']) ?? '';
    $email = trim($_POST['email']) ?? '';
    $tel = (int) trim($_POST['tel']) ?? '';

    $sql = "UPDATE usuarios
            SET nome = ?,
                email = ?,
                tel = ?
            WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nome, $email, $tel, $id_user);

    $location = $_SESSION['index'];
    if ($stmt->execute()) {
        header("Location: ../../pages/{$location}/perfil.php?sucesso=dados_alterados");
        exit;
    } else {
        header("Location: ../../pages/{$location}/perfil.php?erro=dados_nao_alterados");
        exit;
    }
}
