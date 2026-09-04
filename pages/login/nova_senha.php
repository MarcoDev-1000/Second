<?php

if (session_start() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['confirm_rec'])) {
    header("Location: login.php");
}



?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova senha - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css">
    <link rel="stylesheet" href="../../css/styleForm.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>

</body>

</html>