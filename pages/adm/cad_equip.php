<?php

require_once __DIR__ . "/../../script/verifica_login.php";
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
            header("Location: cad_equip.php?sucesso=cad");
            exit;
        } else {
            $msgErro = "Não foi possível cadastrar o equipamento";
            header("Location: cad_equip.php?erro=cad");
            exit;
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
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/pag_cad.css?v=<?php echo time() ?>">
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Cadastro de equipamentos</h2>
                <p>Cadastre novos usuários e consulte os registros existentes no sistema.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Dados do usuário</h3>
                <p>Preencha as informações necessárias para realizar o cadastro.</p>
            </div>
            <form action="" method="POST">
                <section>
                    <h3>Equipamento</h3>
                    <div>
                        <label for="nome">Nome do equipamento:</label>
                        <input type="text" name="nome_equip" id="categ" placeholder="Ex.: 'Computador'" required>
                        <?php if (isset($msgErro_nome)) echo "<p class='msg_erro'><strong>$msgErro_nome</strong></p>" ?>
                    </div>
                    <div>
                        <label for="categ">Categoria</label>
                        <input type="text" name="categ" id="categ" placeholder="Ex.: 'Eletrônico'" required>
                        <?php if (isset($msgErro_categ)) echo "<p class='msg_erro'><strong>$msgErro_num</strong></p>" ?>
                    </div>
                    <div>
                        <label for="espec">Especificações:</label>
                        <textarea name="espec" id="espec" rows="4" cols="50" placeholder="Escreva as especificações e/ou propriedades do equipamento"></textarea>
                        <?php if (isset($msgErro_espec)) echo "<p class='msg_erro'><strong>$msgErro_cap</strong></p>" ?>
                    </div>
                    <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
                    <div class="box_button">
                        <a class="button vermelho" href="index.php">Voltar</a>
                        <button type="submit" class="verde">Cadastrar equipamento</button>
                    </div>
                </section>
            </form>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>