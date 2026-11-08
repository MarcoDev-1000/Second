<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once __DIR__ . "/../conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $nome_equip = trim($_POST['nome_equip'] ?? '');
        $categ = intval(trim($_POST['categ'] ?? ''));
        $espec = intval(trim($_POST['espec'] ?? ''));

        if ($nome_equip == '' || $categ == '') {
            header("Location: ../../pages/adm/cad_equip.php?erro=campo_vazio");
            exit;
        } else {
            $sql = "INSERT INTO equipamentos(nome_equip, cate, espec) VALUE (?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Erro na preparação da consulta: " . $conn->error);
            }

            $stmt->bind_param("sss", $nome_equip, $categ, $espec);

            if (!$stmt->execute()) {
                throw new Exception("Não foi possível cadastrar o equipamento.");
            }

            header("Location: cad_equip.php?sucesso=cad");
            exit;
        }
    } catch (Exception $e) {
        error_log("Erro ao cadastrar equipamentos: " . $e->getMessage() .
            " Codigo do erro: " . $e->getCode() .
            ". Erro no arquivo: " . $e->getFile() .
            ". Erro na linha: " . $e->getLine());
        header("Location: ../../pages/adm/cad_equip.php?erro=cad");
        exit;
    }
}
