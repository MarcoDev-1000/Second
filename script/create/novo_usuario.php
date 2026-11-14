<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../../script/mail/cadastro_usuario_novo.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {

        $nome = trim($_POST["nome"]) ?? '';
        $email = trim($_POST["email"]) ?? '';
        $id_setor = (int)trim($_POST["id_setor"]) ?? 0;
        $adm = (int)trim($_POST["adm"]) ?? 0;
        $senha = trim($_POST["senha"]) ?? '';
        $trocar_senha = 1;
        $via_email = (int)$_POST['enviar_email'] ?? 0;

        if ($nome === '' || $email === '' || $senha === '' || $id_setor === 0) {
            header("Location: ../../pages/adm/cad_usuario.php?erro=campo_vazio");
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: ../../pages/adm/cad_usuario.php?erro=valid_mail");
            exit;
        }

        $sqlCheckSet = "SELECT id_setor FROM setores WHERE id_setor = ?";
        $stmtCheckSet = $conn->prepare($sqlCheckSet);

        if (!$stmtCheckSet) {
            throw new Exception("Erro na preparação da consulta de checagem do setor: " . $conn->error);
        }

        $stmtCheckSet->bind_param("i", $id_setor);

        if (!$stmtCheckSet->execute()) {
            throw new Exception("Não foi possível consultar o setor.");
        }

        $resultCheckSet = $stmtCheckSet->get_result();

        if (!$resultCheckSet || $resultCheckSet->num_rows === 0) {
            header("Location: ../../pages/adm/cad_usuario.php?erro=valid_setor");
            exit;
        }

        $stmtCheckSet->close();

        $sqlCheckEmail = "SELECT email FROM usuarios WHERE email = ?";
        $stmtCheckEmail = $conn->prepare($sqlCheckEmail);

        if (!$stmtCheckEmail) {
            throw new Exception("Erro na preparação da consulta de checagem do email: " . $conn->error);
        }

        $stmtCheckEmail->bind_param("s", $email);

        if (!$stmtCheckEmail->execute()) {
            throw new Exception("Não foi possível consultar o email.");
        }

        $resultCheckEmail = $stmtCheckEmail->get_result();

        if ($resultCheckEmail->num_rows > 0) {
            header("Location: ../../pages/adm/cad_usuario.php?erro=rept_mail");
            exit;
        }

        $stmtCheckEmail->close();

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios
                    (nome, email, id_setor, adm_permissao ,senha, trocar_senha)
                VALUES 
                    (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Erro na preparação da consulta." . $conn->error);
        }

        $stmt->bind_param("ssiisi", $nome, $email, $id_setor, $adm, $senhaHash, $trocar_senha);

        if (!$stmt->execute()) {
            throw new Exception("Não foi possível cadastrar o usuario.");
        }

        if ((int)$via_email == 1) {
            $enviado = enviarAvisoNovoUsuario($email, $nome, $senha);
        }

        header("Location: ../../pages/adm/cad_usuario.php?sucesso=cad");
        exit;
    } catch (Exception $e) {
        error_log("Erro ao cadastrar usuario: " . $e->getMessage() .
            " Codigo do erro: " . $e->getCode() .
            ". Erro no arquivo: " . $e->getFile() .
            ". Erro na linha: " . $e->getLine());
        header("Location: ../../pages/adm/cad_usuario.php?erro=cad");
        exit;
    }
}
