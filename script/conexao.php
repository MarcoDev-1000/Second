<?php

$host = "sql302.infinityfree.com";
$port = 3306;
$socket = "";
$user = "if0_42699472";
$password = "Jv13053195";
$dbname = "if0_42699472_syscontroledesalas";

$conn = new mysqli($host, $user, $password, $dbname, $port, $socket)
    or die('Could not connect to the database server' . mysqli_connect_error());
