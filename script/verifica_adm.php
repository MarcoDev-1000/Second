<?php
require_once __DIR__ . "/verifica_login.php";

if ($_SESSION['adm_permissao'] != 1) {
    header("Location: ../user/index.php");
    exit;
}
