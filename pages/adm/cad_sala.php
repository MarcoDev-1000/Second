<?php

require_once __DIR__ . "/../../script/verifica_adm.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";
require_once __DIR__ . "/../../script/imagens_sala.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de salas - Firjan</title>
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
                <h2>Cadastro de salas</h2>
                <p>Cadastre novas salas no sistema.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Dados da sala</h3>
                <p>Preencha as informações necessárias para realizar o cadastro.</p>
            </div>

            <form action="../../script/create/nova_sala.php" method="POST" enctype="multipart/form-data">
                <section>
                    <h3>Sala</h3>
                    <div>
                        <label for="nome_sala">Nome da sala:</label>
                        <input type="text" name="nome_sala" id="nome_sala" placeholder="Ex.: 'Laboratório'"
                            value="<?= e($nome_sala ?? '') ?>" required>
                    </div>
                    <div>
                        <label for="num">Número:</label>
                        <input type="number" name="num" id="num" placeholder="Ex.: '001'"
                            value="<?= e($nome_sala ?? '') ?>" required>
                        <small>Deve conter apenas números</small>
                    </div>
                    <div>
                        <label for="andar">Andar</label>
                        <input type="number" name="andar" id="andar" min="1" placeholder="Ex.: '1', '2'"
                            value="<?= e($andar ?? '') ?>" required>
                        <small>Deve conter apenas números</small>
                    </div>
                    <div>
                        <label for="cap">Capacidade:</label>
                        <input type="number" name="cap" id="cap" placeholder="Ex.: '040'"
                            value="<?= e($cap ?? '') ?>" required>
                        <small>Deve conter apenas números</small>
                    </div>
                    <div>
                        <label for="descr">Descrição:</label>
                        <textarea id="descr" name="descr" rows="4" cols="50"
                            value="<?= e($descr ?? '') ?>" placeholder="Digite a sua descrição..."></textarea>
                    </div>

                    <div>
                        <label for="imagens">Imagens da sala (opcional):</label>
                        <input type="file" name="imagens[]" id="imagens" accept="image/jpeg,image/png,image/webp" multiple>
                        <small>JPG, PNG ou WEBP, até 3 MB cada, no máximo <?= IMG_SALA_MAX_SALA ?> imagens</small>
                    </div>
                </section>

                <section>
                    <h3>Equipamentos</h3>
                    <p>Adicione os equipamentos e suas quantidades nesta sala (opcional).</p>

                    <div id="lista-equipamentos"></div>

                    <button type="button" class="verde" id="adicionar-equipamento">
                        + Adicionar equipamento
                    </button>

                    <template id="modelo-equipamento">
                        <div class="linha-equipamento">

                            <div>
                                <label>Equipamento:</label>

                                <select data-campo="id_equip" required>
                                    <option value="0">Selecione um equipamento</option>

                                    <?php
                                    $resultEquip = $conn->query(
                                        "SELECT id_equip, nome_equip
                         FROM equipamentos
                         WHERE status_equip = 1
                         ORDER BY nome_equip"
                                    );

                                    while ($e = $resultEquip->fetch_assoc()):
                                    ?>
                                        <option value="<?= (int)$e['id_equip'] ?>">
                                            <?= e($e['nome_equip']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label>Quantidade:</label>
                                <input
                                    type="number"
                                    data-campo="quantidade"
                                    min="1"
                                    step="1"
                                    placeholder="Ex.: 2"
                                    required
                                    disabled>
                            </div>
                            <button class="vermelho" type="button" data-remover>
                                Remover
                            </button>
                        </div>
                    </template>
                </section>
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde">Cadastrar sala</button>
                </div>
            </form>
        </section>
    </main>
    <?php include("../../includes/loading.php") ?>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <script>
        const dados = await executarComLoading(async function() {

            const resposta = await fetch(
                "../../script/create/nova_sala.php"
            );

            if (!resposta.ok) {
                throw new Error("Não foi possível cadastrar a sala.");
            }

            return await resposta.json();

        }, "Cadastrando sala...");
    </script>
    <script>
        const lista = document.getElementById("lista-equipamentos");
        const modelo = document.getElementById("modelo-equipamento");
        const botaoAdicionar = document.getElementById("adicionar-equipamento");

        let proximoIndice = 0;

        function adicionarEquipamento() {
            const fragmento = modelo.content.cloneNode(true);
            const linha = fragmento.querySelector(".linha-equipamento");

            const select = linha.querySelector('[data-campo="id_equip"]');
            const quantidade = linha.querySelector('[data-campo="quantidade"]');
            const botaoRemover = linha.querySelector("[data-remover]");

            select.name = `equipamentos[${proximoIndice}][id_equip]`;
            quantidade.name = `equipamentos[${proximoIndice}][quantidade]`;

            proximoIndice++;

            select.addEventListener("change", () => {
                const selecionado = select.value !== "0";

                quantidade.disabled = !selecionado;

                if (!selecionado) {
                    quantidade.value = "";
                    quantidade.placeholder = "Selecione um equipamento primeiro";
                } else {
                    quantidade.placeholder = "Ex.: 2";
                }

                atualizarOpcoes();
            });

            quantidade.addEventListener("input", () => {
                if (quantidade.value !== "" && Number(quantidade.value) < 1) {
                    quantidade.setCustomValidity("Informe uma quantidade maior que zero.");
                } else {
                    quantidade.setCustomValidity("");
                }
            });

            botaoRemover.addEventListener("click", () => {
                linha.remove();
                atualizarOpcoes();
            });

            lista.appendChild(fragmento);

            atualizarOpcoes();
        }

        function atualizarOpcoes() {
            const linhas = lista.querySelectorAll(".linha-equipamento");

            const selecionados = [...linhas]
                .map(linha => linha.querySelector('[data-campo="id_equip"]').value)
                .filter(valor => valor !== "0");

            linhas.forEach(linha => {
                const select = linha.querySelector('[data-campo="id_equip"]');

                [...select.options].forEach(opcao => {
                    if (opcao.value === "0") {
                        opcao.disabled = false;
                        return;
                    }

                    opcao.disabled =
                        selecionados.includes(opcao.value) &&
                        select.value !== opcao.value;
                });
            });
        }

        botaoAdicionar.addEventListener("click", adicionarEquipamento);
    </script>
</body>

</html>