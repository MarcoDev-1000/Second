<?php

require_once __DIR__ . "/../../script/conexao.php";
/* 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login/login.php");
    exit;
}
if ($_SESSION['adm_permissao'] != 1) {
    header("Location: index.php");
    exit;
}
 */
$sql_set = "SELECT * FROM setores";
$result_set = $conn->query($sql_set);
$num_set = $result_set->num_rows;

$sql_seta = "SELECT * FROM setores WHERE status_set = 1";
$result_seta = $conn->query($sql_seta);
$num_seta = $result_seta->num_rows;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css">
    <link rel="stylesheet" href="../../css/styleIndex.css">
    <?php include("../../includes/website_icon.php") ?>
    <style>
        main {
            display: flex;
            justify-content: space-around;
        }

        section {
            min-width: 20%;
            background-color: #08045c;
        }

        h2,
        p {
            color: #FFFFFF;
        }
    </style>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <section class="card">
            <h2>Criar novo Setor</h2>
            <a class="button" href="cad_setor.php">+</a>

            <div>
                <p>Total de setores: <?php echo "$num_set" ?></p>
            </div>
            <div>
                <p>Setores ativos: <?php echo "$num_seta" ?>
            </div>
            <div>
                <p>Total cadastrado:</p>
            </div>
        </section>
        <section class="card">
            <h2>Criar novo usuário</h2>
            <a class="button" href="cad_usuario.php">+</a>
        </section>
        <section class="card">
            <h2>Criar nova sala</h2>
            <a class="button" href="cad_sala.php">+</a>
        </section>
        <section class="card">
            <h2>Criar agenda</h2>
            <a class="button" href="">+</a>
        </section>
    </main>
    <script src="script.js"></script>
</body>

</html>