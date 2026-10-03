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
}

/* require_once __DIR__ . "/../../script/tempo_sessao.php"; */
