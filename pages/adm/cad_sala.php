<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome_sala = trim($_POST['nome_sala'] ?? '');
    $num = trim($_POST['num']);
    $cap = $_POST['cap'];
    $descr = trim($_POST['descr'] ?? '');

    if ($nome_sala === '') {
        $msgErro_nome = "Escreva o nome da sala";
    } elseif (!is_numeric($num)) {
        $msgErro_num = "Digite apenas números";
    } elseif (!is_numeric($cap)) {
        $msgErro_cap = "Digite apenas números";
    } else {
        $sql = "INSERT INTO salas(nome_sala, numero, capacidade, descricao)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param('siis', $nome_sala, $num, $cap, $descr);
        if ($stmt->execute()) {
            $msgOk = "Sala cadastrada com sucesso!";
        } else {
            echo "Erro!" . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de salas - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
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
        <h2>Cadastro de salas</h2>

        <section>
            <h3>Criar sala</h3><br>
            <form action="" method="POST">
                <label for="nome_sala">Nome:</label>
                <input type="text" name="nome_sala" id="nome_sala" placeholder="Ex.: 'Laboratório'" required>
                <?php if (isset($msgErro_nome)) echo "<p class='msg_erro'><strong>$msgErro_nome</strong></p>" ?>

                <label for="num">Número:</label>
                <input type="text" name="num" id="num" placeholder="Ex.: '001'" required>
                <small>Deve conter apenas números</small>
                <?php if (isset($msgErro_num)) echo "<p class='msg_erro'><strong>$msgErro_num</strong></p>" ?>

                <label for="cap">Capacidade:</label>
                <input type="text" name="cap" id="cap" placeholder="Ex.: '040'" required>
                <small>Deve conter apenas números</small>
                <?php if (isset($msgErro_cap)) echo "<p class='msg_erro'><strong>$msgErro_cap</strong></p>" ?>

                <label for="descr">Descrição:</label>
                <textarea id="descr" name="descr" rows="4" cols="50" placeholder="Digite a sua descrição..."></textarea>

                <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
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