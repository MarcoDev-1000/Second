<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once __DIR__ . "/../conexao.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    try {
        $nome_set = trim($_POST['nome_set'] ?? '');

        if ($nome_set === '') {
            header("Location: ../../pages/adm/cad_setor.php?erro=campo_vazio");
            exit;
        }

        if (mb_strlen($nome_set, "UTF-8") > 50) {
            header("Location: ../../pages/adm/cad_setor.php?erro=texto_longo");
            exit;
        }

        $check = $conn->prepare("SELECT nome_set FROM setores WHERE nome_set = ?");
        $check->bind_param("s", $nome_set);
        $check->execute();
        $res = $check->get_result();
        if ($res->num_rows > 0) {
            header("Location: ../../pages/adm/cad_setor.php?erro=rept_set");
            exit;
        }

        $sql = "INSERT INTO setores(nome_set) VALUES (?)";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Erro na preparação da consulta: " . $conn->error);
        }

        $stmt->bind_param("s", $nome_set);

        if (!$stmt->execute()) {
            throw new Exception("Não foi possível cadastrar o setor.");
        }

        header("Location: ../../pages/adm/cad_setor.php?sucesso=cad");
        exit;
    } catch (Exception $e) {
        error_log("Erro ao cadastrar setor: " . $e->getMessage() .
            " Codigo do erro: " . $e->getCode() .
            ". Erro no arquivo: " . $e->getFile() .
            ". Erro na linha: " . $e->getLine());
        header("Location: ../../pages/adm/cad_setor.php?erro=cad");
        exit;
    }
}
