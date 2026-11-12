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
                <p>Cadastre novos equipamentos no sistema.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Dados do equipamento</h3>
                <p>Preencha as informações necessárias para realizar o cadastro.</p>
            </div>
            <form action="../../script/create/novo_equip.php" method="POST">
                <section>
                    <h3>Equipamento</h3>
                    <div>
                        <label for="nome">Nome do equipamento:</label>
                        <input type="text" name="nome_equip" id="categ" placeholder="Ex.: 'Computador'" required>
                    </div>
                    <div>
                        <label for="categ">Categoria</label>
                        <input type="text" name="categ" id="categ" placeholder="Ex.: 'Eletrônico'" required>
                    </div>
                    <div>
                        <label for="espec">Especificações:</label>
                        <textarea name="espec" id="espec" rows="4" cols="50" placeholder="Escreva as especificações e/ou propriedades do equipamento"></textarea>
                    </div>
                    <div class="box_button">
                        <a class="button vermelho" href="index.php">Voltar</a>
                        <button type="submit" class="verde">Cadastrar equipamento</button>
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
                "../../script/create/novo_equip.php"
            );

            if (!resposta.ok) {
                throw new Error("Não foi possível cadastrar o equipamento.");
            }

            return await resposta.json();

        }, "Cadastrando equipamento...");
    </script>
</body>

</html>