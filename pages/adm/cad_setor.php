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
            } else {
                $msgErro = "Não foi possível cadastrar esse setor";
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
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <?php include("../../includes/website_icon.php") ?>
    <style>
        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
    </style>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <h2>Cadastro de setores</h2>

        <section>
            <h3>Setor</h3><br>
            <form action="" method="POST">
                <label for="nome_set">Nome:</label>
                <input type="text" name="nome_set" id="nome_set" placeholder="Ex.: 'Adiministração', 'Secretaria', 'Professor', etc...">
                <?php if (isset($msgErro)) echo "<p class='msg_erro'><strong>$msgErro</strong></p>" ?>
                <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
                <input type="hidden" name="status" value="1">
                <small>Ao adicionar um setor, certifique-se que o nome esteja escrito corretamente, para evitar erros de ortografia</small>
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde">Cadastrar</button>
                </div>
            </form>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>