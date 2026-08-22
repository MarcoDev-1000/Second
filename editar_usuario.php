<?php
require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido.");
}

$id_usuario = isset($_POST['id_usuario']) ? (int) $_POST['id_usuario'] : 0;
$nome = trim($_POST['nome']);
$setor = trim($_POST['setor']);
$email = trim($_POST['email']);
$telefone = trim($_POST['telefone']);
$adm_permissao = isset($_POST['adm_permissao']) ? (int) $_POST['adm_permissao'] : 0;
$id_setor = (int) $_POST['id_setor'];

if (
    $nome === '' || $setor === '' || $email === '' ||
    $adm_permissao < 0 || $id_setor <= 0
) {
    die("Dados inválidos.");
}

if ($id_usuario > 0) {
    $stmt = $conn->prepare(
        "UPDATE usuarios
         SET nome=?, setor=?, email=?, telefone=?, adm_permissao=?, id_setor=?
         WHERE id_usuario=?"
    );
    $stmt->bind_param(
        "ssssii",
        $nome,
        $setor,
        $email,
        $adm_permissao,
        $id_setor
    );
} else {
    $stmt = $conn->prepare(
        "INSERT INTO usuarios
         (nome, setor, email, telefone, adm_permissao, id_setor)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "ssssii",
        $nome,
        $setor,
        $email,
        $adm_permissao,
        $id_setor
    );
}

$stmt->execute();

header("Location: usuario.php");
exit;
