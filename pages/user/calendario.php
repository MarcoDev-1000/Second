<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel='stylesheet' href='../../script/fullcalendar/dist/skeleton.css' />
    <link rel='stylesheet' href='../../script/fullcalendar/dist/themes/classic/theme.css' />
    <link rel='stylesheet' href='../../script/fullcalendar/dist/themes/classic/palette.css' />
    <link rel="stylesheet" href="../../css/pag_calendar.css?v=<?= time() ?>">
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_user.php") ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Consultar agendas</h2>
                <p>Analise as agendas pendentes e futuras agendadas.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">
            <div id='calendar'></div>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <script src="../../script/calendar.js"></script>
    <script src='../../script/fullcalendar/dist/fullcalendar.global.js'></script>
    <script src='../../script/fullcalendar/dist/themes/classic/global.js'></script>
</body>

</html>