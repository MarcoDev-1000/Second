<?php
require_once __DIR__ . "/../../script/conexao.php";

if (!isset($_GET['id_usuario'])) {
    die("ID não informado.");
}

$id = (int) $_GET['id_usuario'];

$stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

header("Location: usuario.php");
exit;