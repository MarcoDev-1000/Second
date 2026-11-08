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
            header("Location: ../../pages/adm/cad_equip.php?erro=campo_vazio");
            exit;
        }


        $check = $conn->prepare("SELECT nome_set FROM setores WHERE nome_set = ?");
        $check->bind_param("s", $nome_set);
        $check->execute();
        $res = $check->get_result();
        if ($res->num_rows > 0) {
            $msgErro = "Esse setor já foi cadastrado";
        } else {
            $sql = "INSERT INTO setores(nome_set) VALUES (?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $nome_set);

            if ($stmt->execute()) {
                $msgOk = "Cadastro realizado com sucesso!";
                header("Location: cad_setor.php?sucesso=cad");
                exit;
            } else {
                $msgErro = "Não foi possível cadastrar esse setor";
                header("Location: cad_setor.php?erro=cad");
                exit;
            }
        }
    } catch (Exception $e) {
    }
}
