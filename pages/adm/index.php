<?php


if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/* if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login/login.php");
    exit;
}
if ($_SESSION['adm_permissao'] != 1) {
    header("Location: ../user/index.php");
    exit;
} */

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

$total_equip = $conn->query("SELECT COUNT(*) AS total_equipamentos FROM equipamentos")->fetch_assoc();
$total_equip_at = $conn->query("SELECT COUNT(*) AS total_equipamentos_ativas FROM equipamentos WHERE status_equip = 1")->fetch_assoc();
$total_equip_ina = $conn->query("SELECT COUNT(*) AS total_equipamentos_inativas FROM equipamentos WHERE status_equip = 0")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css">
    <link rel="stylesheet" href="../../css/styleIndex.css">
    <link rel="stylesheet" href="../../css/pag_indexadm.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <h2>Bem vindo, <?php echo htmlspecialchars($_SESSION['nome'] ?? "Visitante", ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <section class="cards_cad">
            <div class="card_cad">
                <div class="titulo_cad">
                    <h3>Novo</h3>
                    <h3>setor</h3>
                    <br>
                    <a class="button btn_cad" href="cad_setor.php">+</a>
                </div>
                <br>
                <div class="infos_cad">
                    <div class="info_cad">
                        <p>Total de setores:</p>
                        <span><?php echo $total_set['total_setores'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Setores ativos:</p>
                        <span><?php echo $total_set_at['total_setores_ativos'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Setores inativos:</p>
                        <span><?php echo $total_set_ina['total_setores_inativos'] ?></span>
                    </div>
                </div>
            </div>

            <div class="card_cad">
                <div class="titulo_cad">
                    <h3>Novo</h3>
                    <h3>usuário</h3>
                    <br>
                    <a class="button btn_cad" href="cad_usuario.php">+</a>
                </div>
                <br>
                <div class="infos_cad">
                    <div class="info_cad">
                        <p>Total de usuários:</p>
                        <span><?php echo $total_usu['total_usuarios'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Usuários ativos:</p>
                        <span><?php echo $total_usu_at['total_usuarios_ativos'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Usuários inativos:</p>
                        <span><?php echo $total_usu_ina['total_usuarios_inativos'] ?></span>
                    </div>
                </div>
            </div>

            <div class="card_cad">
                <div class="titulo_cad">
                    <h3>Nova</h3>
                    <h3>sala</h3>
                    <br>
                    <a class="button btn_cad" href="cad_sala.php">+</a>
                </div>
                <br>
                <div class="infos_cad">
                    <div class="info_cad">
                        <p>Total de salas:</p>
                        <span><?php echo $total_sala['total_salas'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Salas ativas:</p>
                        <span><?php echo $total_sala_at['total_salas_ativas'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Salas inativas:</p>
                        <span><?php echo $total_sala_ina['total_salas_inativas'] ?></span>
                    </div>
                </div>
            </div>

            <div class="card_cad">
                <div class="titulo_cad">
                    <h3>Novo</h3>
                    <h3>equipamento</h3>
                    <br>
                    <a class="button btn_cad" href="cad_equip.php">+</a>
                </div>
                <br>
                <div class="infos_cad">
                    <div class="info_cad">
                        <p>Total de equipamentos:</p>
                        <span><?php echo $total_equip['total_equipamentos'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Equipamentos ativos:</p>
                        <span><?php echo $total_equip_at['total_equipamentos_ativas'] ?></span>
                    </div>
                    <div class="info_cad">
                        <p>Equipamentos inativos:</p>
                        <span><?php echo $total_equip_ina['total_equipamentos_inativas'] ?></span>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>