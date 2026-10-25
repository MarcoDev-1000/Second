<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nome_set = trim($_POST['nome_set'] ?? '');

    if ($nome_set === '') {
        $msgErro = "Escreva o nome do setor";
    } else {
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
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de setores - Firjan</title>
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
                <h2>Cadastro de setores</h2>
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
                    <h3>Setor</h3>
                    <div>
                        <label for="nome_set">Nome do setor:</label>
                        <input type="text" name="nome_set" id="nome_set" placeholder="Ex.: 'Adiministração', 'Secretaria', 'Professor', etc...">
                    </div>
                    <?php if (isset($msgErro)) echo "<p class='msg_erro'><strong>$msgErro</strong></p>" ?>

                    <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
                    <input type="hidden" name="status" value="1">
                    <small>Ao adicionar um setor, certifique-se que o nome esteja escrito corretamente, para evitar erros de ortografia</small>
                    <div class="box_button">
                        <a class="button vermelho" href="index.php">Voltar</a>
                        <button type="submit" class="verde">Cadastrar setor</button>
                    </div>
                </section>
            </form>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>