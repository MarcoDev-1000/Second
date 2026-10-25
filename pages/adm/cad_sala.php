<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/imagens_sala.php";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome_sala = trim($_POST['nome_sala'] ?? '');
    $num = trim($_POST['num'] ?? '');
    $andar = trim($_POST['andar'] ?? '');
    $cap = trim($_POST['cap'] ?? '');
    $descr = trim($_POST['descr']) ?? 'Sem descrição';
    $equipamentos = $_POST['equipamentos'] ?? [];

    if ($nome_sala === '') {
        $msgErro = "Escreva o nome da sala.";
    } elseif (
        $num === '' || !ctype_digit($num)
        || $andar === '' || !ctype_digit($andar)
        || $cap === '' || !ctype_digit($cap)
    ) {
        $msgErro = "Número, andar e capacidade devem ser números inteiros válidos.";
    } elseif ((int)$cap < 1) {
        $msgErro = "A capacidade deve ser maior que zero.";
    } else {
        $listaValidada = [];
        $idsUsados = [];

        foreach ($equipamentos as $item) {

            $idEquip = filter_var(
                $item['id_equip'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantidade = filter_var(
                $item['quantidade'] ?? null,
                FILTER_VALIDATE_INT
            );
            if ($idEquip === 0 || $idEquip === false || $idEquip === null) {
                continue;
            }

            if (
                $idEquip < 1 ||
                $quantidade === false ||
                $quantidade === null ||
                $quantidade < 1
            ) {
                $msgErro = "Selecione equipamentos válidos e informe quantidades maiores que zero.";
                break;
            }

            if (isset($idsUsados[$idEquip])) {
                $msgErro = "Você selecionou o mesmo equipamento mais de uma vez.";
                break;
            }

            $idsUsados[$idEquip] = true;

            $listaValidada[] = [
                'id_equip' => $idEquip,
                'quantidade' => $quantidade
            ];
        }

        if (!isset($msgErro)) {

            try {
                $conn->begin_transaction();

                $sqlSala = "INSERT INTO salas
                    (nome_sala, numero, andar, capacidade, descricao)
                    VALUES (?, ?, ?, ?, ?)";

                $stmtSala = $conn->prepare($sqlSala);

                if (!$stmtSala) {
                    throw new Exception("Erro ao preparar o cadastro da sala.");
                }

                $numero = (int)$num;
                $nivel = (int)$andar;
                $capacidade = (int)$cap;

                $stmtSala->bind_param(
                    "siiis",
                    $nome_sala,
                    $numero,
                    $nivel,
                    $capacidade,
                    $descr
                );

                if (!$stmtSala->execute()) {
                    throw new Exception("Não foi possível cadastrar a sala.");
                }

                $id_nova_sala = $conn->insert_id;
                $stmtSala->close();

                $sqlEquip = "INSERT INTO sala_equipamentos
                    (id_sala, id_equip, quantidade)
                    VALUES (?, ?, ?)";

                $stmtEquip = $conn->prepare($sqlEquip);

                if (!$stmtEquip) {
                    throw new Exception("Erro ao preparar os equipamentos.");
                }

                foreach ($listaValidada as $item) {

                    $idEquip = $item['id_equip'];
                    $quantidade = $item['quantidade'];

                    $stmtEquip->bind_param(
                        "iii",
                        $id_nova_sala,
                        $idEquip,
                        $quantidade
                    );

                    if (!$stmtEquip->execute()) {
                        throw new Exception("Erro ao associar um equipamento à sala.");
                    }
                }

                $stmtEquip->close();
                $conn->commit();

                $img = img_sala_salvar(
                    $conn,
                    $id_nova_sala,
                    $_FILES['imagens'] ?? []
                );

                if (!empty($img['erros'])) {
                    $_SESSION['img_sala_msg'] = [
                        'ok' => $img['salvas'],
                        'erros' => $img['erros']
                    ];

                    header("Location: imagens_sala.php?id=" . $id_nova_sala);
                    exit;
                }

                header("Location: cad_sala.php?sucesso=cad");
                exit;
            } catch (Throwable $e) {

                $conn->rollback();

                error_log("Erro ao cadastrar sala: " . $e->getMessage());

                header("Location: cad_sala.php?erro=cad");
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
                <p>Cadastre novos usuários e consulte os registros existentes no sistema.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Dados da Sala</h3>
                <p>Preencha as informações necessárias para realizar o cadastro.</p>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <section>
                    <h3>Sala</h3>
                    <div>
                        <label for="nome_sala">Nome da sala:</label>
                        <input type="text" name="nome_sala" id="nome_sala" placeholder="Ex.: 'Laboratório'"
                            value="<?= htmlspecialchars($nome_sala ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <?php if (isset($msgErro_nome)) echo "<p class='msg_erro'><strong>$msgErro_nome</strong></p>" ?>
                    <div>
                        <label for="num">Número:</label>
                        <input type="number" name="num" id="num" placeholder="Ex.: '001'"
                            value="<?= htmlspecialchars($nome_sala ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        <small>Deve conter apenas números</small>
                        <?php if (isset($msgErro_num)) echo "<p class='msg_erro'><strong>$msgErro_num</strong></p>" ?>
                    </div>
                    <div>
                        <label for="andar">Andar</label>
                        <input type="number" name="andar" id="andar" placeholder="Ex.: '1', '2'"
                            value="<?= htmlspecialchars($andar ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        <small>Deve conter apenas números</small>
                        <?php if (isset($msgErro_andar)) echo "<p class='msg_erro'><strong>$msgErro_andar</strong></p>" ?>
                    </div>
                    <div>
                        <label for="cap">Capacidade:</label>
                        <input type="number" name="cap" id="cap" placeholder="Ex.: '040'"
                            value="<?= htmlspecialchars($cap ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        <small>Deve conter apenas números</small>
                        <?php if (isset($msgErro_cap)) echo "<p class='msg_erro'><strong>$msgErro_cap</strong></p>" ?>
                    </div>
                    <div>
                        <label for="descr">Descrição:</label>
                        <textarea id="descr" name="descr" rows="4" cols="50"
                            value="<?= htmlspecialchars($descr ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Digite a sua descrição..."></textarea>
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
                                            <?= htmlspecialchars(
                                                $e['nome_equip'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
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
                <?php if (isset($msgErro)) echo "<p class='msg_erro'><strong>$msgErro</strong></p>" ?>
                <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde">Cadastrar sala</button>
                </div>
            </form>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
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