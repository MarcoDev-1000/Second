<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$tempo_maximo = 30 * 60;

if (isset($_SESSION['ultimo_acesso'])) {
    $tempo_inativo = time() - $_SESSION['ultimo_acesso'];
    if ($tempo_inativo > $tempo_maximo) {
        session_unset();
        session_destroy();
        header("Location: ../login/login.php?msg=sessao_expirada");
        exit();
    }
}

$_SESSION['ultimo_acesso'] = time();
