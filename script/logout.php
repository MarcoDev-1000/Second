<?php
session_start();
unset($_SESSION["id_usuario"]);
session_destroy();
header("Location: ../pages/login/login.php");
exit;
