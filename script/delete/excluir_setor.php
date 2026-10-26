<?php
require_once __DIR__ . "/../conexao.php";

if (!isset($_GET['id'])) {
    die("ID não informado.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM setores WHERE id_setor = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../../pages/adm/registros.php?tipo=setores&sucesso=excluir_setor");
exit;
