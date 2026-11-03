<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["id_usuario"]) ||
    !isset($_SESSION["adm_permissao"])
) {
    header("Location: ../login/login.php");
    exit;
}

require_once __DIR__ . "/buscar_user.php";

if (
    isset($_SESSION['trocar_senha']) &&
    $_SESSION['trocar_senha'] === true
) {
    header("Location: alterar_senha.php");
    exit;
}

require_once __DIR__ . "/tempo_sessao.php";

require_once __DIR__ . "/atualiza_status_agenda.php";
require_once __DIR__ . "/atualizar_status_sala.php";
require_once __DIR__ . "/atualizar_status_user.php";
