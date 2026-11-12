<?php

require_once __DIR__ . "/../../script/verifica_adm.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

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
                <p>Cadastre novos setores no sistema.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Dados do setor</h3>
                <p>Preencha as informações necessárias para realizar o cadastro.</p>
            </div>

            <form action="../../script/create/novo_setor.php" method="POST">
                <section>
                    <h3>Setor</h3>
                    <div>
                        <label for="nome_set">Nome do setor:</label>
                        <input type="text" name="nome_set" id="nome_set" placeholder="Ex.: 'Adiministração', 'Secretaria', 'Professor', etc...">
                        <small>Certifique-se que o nome esteja escrito corretamente, para evitar erros de ortografia</small>
                    </div>
                    <div class="box_button">
                        <a class="button vermelho" href="index.php">Voltar</a>
                        <button type="submit" class="verde">Cadastrar setor</button>
                    </div>
                </section>
            </form>
        </section>
    </main>
    <?php include("../../includes/loading.php") ?>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <script>
        const dados = await executarComLoading(async function() {

            const resposta = await fetch(
                "../../script/create/novo_setor.php"
            );

            if (!resposta.ok) {
                throw new Error("Não foi possível cadastrar o setor.");
            }

            return await resposta.json();

        }, "Cadastrando setor...");
    </script>
</body>

</html>