<?php

/* 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login/login.php");
    exit;
}
if ($_SESSION['adm_permissao'] != 1) {
    header("Location: ../user/index.php");
    exit;
    }
*/

require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_equip = trim($_POST['nome_equip'] ?? '');
    $categ = trim($_POST['categ'] ?? '');
    $espec = trim($_POST['espec'] ?? '');

    if ($nome_equip == '') {
        $msgErro = "Nome não foi preenchido";
    } elseif ($categ == '') {
        $msgErro = "Categoria não foi informada";
    } else {
        $sql = "INSERT INTO equipamentos(nome_equip, categ, espec) VALUE (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nome_equip, $categ, $espec);
        if ($stmt->execute()) {
            $msgOk = "Equipamento cadastrado com sucesso!";
        } else {
            $msgErro = "Não foi possível cadastrar o equipamento";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de equipamentos - Firjan</title>
    <link rel="stylesheet" href="/PurpleChairSenai/css/union.css">
    <link rel="stylesheet" href="/PurpleChairSenai/css/styleIndex.css">
    <?php include("../../includes/website_icon.php") ?>
    <style>
        form {
            display: flex;
            flex-direction: column;
            gap: 0.50rem;
        }
    </style>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <h2>Cadastro de equipamentos</h2>
        <section>
            <h3>Criar equipamentos</h3><br>
            <form action="" method="POST">
                <label>
                    <h4>Nome do equipamento:</h4><br>
                    <input type="text" name="nome_equip" placeholder="Ex.: 'Computador'" required>
                    <?php if (isset($msgErro_nome)) echo "<p class='msg_erro'><strong>$msgErro_nome</strong></p>" ?>
                </label>
                <label>
                    <h4>Categoria</h4>
                    <input type="text" name="categ" placeholder="Ex.: 'Eletrônico'" required>
                    <?php if (isset($msgErro_categ)) echo "<p class='msg_erro'><strong>$msgErro_num</strong></p>" ?>
                </label>
                <label>
                    <h4>Especificações:</h4>
                    <textarea name="espec" rows="4" cols="50" placeholder="Escreva as especificações e/ou propriedades do equipamento"></textarea>
                    <?php if (isset($msgErro_espec)) echo "<p class='msg_erro'><strong>$msgErro_cap</strong></p>" ?>
                </label>

                <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde">Cadastrar</button>
                </div>
            </form>
        </section>
    </main>
</body>

</html>