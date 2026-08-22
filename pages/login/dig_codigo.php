<?php

include("../../script/conexao.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../script/conexao.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de segurança - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css">
    <link rel="stylesheet" href="../../css/styleForm.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>

</body>

</html>