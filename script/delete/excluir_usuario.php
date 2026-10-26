<?php
require_once __DIR__ . "/../conexao.php";

if (!isset($_GET['id'])) {
    die("ID não informado.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../../pages/adm/registros.php?tipo=usuarios&sucesso=excluir_user");
exit;
