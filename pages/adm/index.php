<?php

/* 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login/login.php");
    exit;
}
if ($_SESSION['adm_permissao'] != 1) {
    header("Location: ../user/index.php");
    exit;
    }
*/
require_once __DIR__ . "/../../script/conexao.php";

$total_set = $conn->query("SELECT COUNT(*) AS total_setores FROM setores")->fetch_assoc();
$total_set_at = $conn->query("SELECT COUNT(*) AS total_setores_ativos FROM setores WHERE status_set = 1")->fetch_assoc();
$total_set_ina = $conn->query("SELECT COUNT(*) AS total_setores_inativos FROM setores WHERE status_set = 0")->fetch_assoc();

$total_usu = $conn->query("SELECT COUNT(*) AS total_usuarios FROM usuarios")->fetch_assoc();
$total_usu_at = $conn->query("SELECT COUNT(*) AS total_usuarios_ativos FROM usuarios WHERE status = 1")->fetch_assoc();
$total_usu_ina = $conn->query("SELECT COUNT(*) AS total_usuarios_inativos FROM usuarios WHERE status = 0")->fetch_assoc();

$total_sala = $conn->query("SELECT COUNT(*) AS total_salas FROM salas")->fetch_assoc();
$total_sala_at = $conn->query("SELECT COUNT(*) AS total_salas_ativas FROM salas WHERE status_sala = 1")->fetch_assoc();
$total_sala_ina = $conn->query("SELECT COUNT(*) AS total_salas_inativas FROM salas WHERE status_sala = 0")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Firjan</title>
    <link rel="stylesheet" href="/PurpleChairSenai/css/union.css">
    <link rel="stylesheet" href="/PurpleChairSenai/css/styleIndex.css">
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
                <p>Total de setores: <?php echo $total_set['total_setores'] ?></p>
            </div>
            <div>
                <p>Setores ativos: <?php echo $total_set_at['total_setores_ativos'] ?> </p>
            </div>
            <div>
                <p>Setores inativos: <?php echo $total_set_ina['total_setores_inativos'] ?> </p>
            </div>
        </section>
        <section class="card">
            <h2>Criar novo usuário</h2>
            <a class="button" href="cad_usuario.php">+</a>

            <div>
                <p>Total de usuários: <?php echo $total_usu['total_usuarios'] ?></p>
            </div>
            <div>
                <p>Usuários ativos: <?php echo $total_usu_at['total_usuarios_ativos'] ?></p>
            </div>
            <div>
                <p>Usuário inativos: <?php echo $total_usu_ina['total_usuarios_inativos'] ?></p>
            </div>
        </section>
        <section class="card">
            <h2>Criar nova sala</h2>
            <a class="button" href="cad_sala.php">+</a>

            <div>
                <p>Total de salas: <?php echo $total_sala['total_salas'] ?></p>
            </div>
            <div>
                <p>Salas ativas: <?php echo $total_sala_at['total_salas_ativas'] ?></p>
            </div>
            <div>
                <p>Salas inativas: <?php echo $total_sala_ina['total_salas_inativas'] ?></p>
            </div>
        </section>
        <section class="card">
            <h2>Criar agenda</h2>
            <a class="button" href="">+</a>
        </section>
    </main>
    <script src="script.js"></script>
</body>

</html>