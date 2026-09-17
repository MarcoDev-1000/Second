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
    <link rel="stylesheet" href="/PurpleChairSenai/css/pag_indexadm.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <section class="card">
            <h2>Criar novo Setor</h2>
            <a class="button btn_cad" href="cad_setor.php">+</a>

            <div>
                <p>Total de setores:</p>
                <span><?php echo $total_set['total_setores'] ?></span>
            </div>
            <div>
                <p>Setores ativos:</p>
                <span><?php echo $total_set_at['total_setores_ativos'] ?></span>
            </div>
            <div>
                <p>Setores inativos:</p>
                <span><?php echo $total_set_ina['total_setores_inativos'] ?></span>
            </div>
        </section>
        <section class="card">
            <h2>Criar novo usuário</h2>
            <a class="button btn_cad" href="cad_usuario.php">+</a>

            <div>
                <p>Total de usuários:</p>
                <span><?php echo $total_usu['total_usuarios'] ?></span>
            </div>
            <div>
                <p>Usuários ativos:</p>
                <span><?php echo $total_usu_at['total_usuarios_ativos'] ?></span>
            </div>
            <div>
                <p>Usuário inativos:</p>
                <span><?php echo $total_usu_ina['total_usuarios_inativos'] ?></span>
            </div>
        </section>
        <section class="card">
            <h2>Criar nova sala</h2>
            <a class="button btn_cad" href="cad_sala.php">+</a>

            <div>
                <p>Total de salas:</p>
                <span><?php echo $total_sala['total_salas'] ?></span>
            </div>
            <div>
                <p>Salas ativas:</p>
                <span><?php echo $total_sala_at['total_salas_ativas'] ?></span>
            </div>
            <div>
                <p>Salas inativas:</p>
                <span><?php echo $total_sala_ina['total_salas_inativas'] ?></span>
            </div>
        </section>
        <section class="card">
            <h2>Criar agenda</h2>
            <a class="button btn_cad" href="">+</a>
        </section>
    </main>
    <script src="script.js"></script>
</body>

</html>