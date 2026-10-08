<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel='stylesheet' href='../../script/fullcalendar/dist/skeleton.css' />
    <link rel='stylesheet' href='../../script/fullcalendar/dist/themes/classic/theme.css' />
    <link rel='stylesheet' href='../../script/fullcalendar/dist/themes/classic/palette.css' />
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_user.php") ?>
    <main>
        <div id='calendar'></div>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <script src="../../script/calendar.js"></script>
    <script src='../../script/fullcalendar/dist/fullcalendar.global.js'></script>
    <script src='../../script/fullcalendar/dist/themes/classic/global.js'></script>
</body>

</html>