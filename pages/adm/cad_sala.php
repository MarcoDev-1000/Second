<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/imagens_sala.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome_sala = trim($_POST['nome_sala'] ?? '');
    $num = trim($_POST['num']) ?? 0;
    $andar = trim($_POST['andar']) ?? 0;
    $cap = trim($_POST['cap']) ?? 0;
    $descr = trim($_POST['descr'] ?? '');

    if ($nome_sala === '') {
        $msgErro_nome = "Escreva o nome da sala";
    } elseif (!is_numeric($num)) {
        $msgErro_num = "Digite apenas números";
    } elseif (!is_numeric($cap)) {
        $msgErro_cap = "Digite apenas números";
    } elseif (!is_numeric($andar)) {
        $msgErro_andar = "Digite apenas números";
    } elseif (strlen($andar) >= 100) {
        $msgErro_andar = "Esse nível de andar não é valido";
    } else {
        $sql = "INSERT INTO salas(nome_sala, numero, andar, capacidade, descricao)
                VALUES (?, ?, ?, ?, ?)";

        if (!$stmt = $conn->prepare($sql)) {
            header("Location: cad_sala.php?erro=stmt");
            exit;
        }
        $stmt->bind_param('siiis', $nome_sala, $num, $andar, $cap, $descr);
        if ($stmt->execute()) {
            $id_nova_sala = $conn->insert_id;
            $img = img_sala_salvar($conn, $id_nova_sala, $_FILES['imagens'] ?? []);

            // Se alguma imagem falhou, leva o admin para a tela de imagens da sala
            if (!empty($img['erros'])) {
                $_SESSION['img_sala_msg'] = ['ok' => $img['salvas'], 'erros' => $img['erros']];
                header("Location: imagens_sala.php?id=" . $id_nova_sala);
                exit;
            }

            $msgOk = "Sala cadastrada com sucesso!";
            header("Location: cad_sala.php?sucesso=cad");
            exit;
        } else {
            $msgErro = "Não foi posssível realizar o cadastro dessa sala";
            header("Location: cad_sala.php?erro=cad");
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

                    <?php if (isset($msgErro)) echo "<p class='msg_erro'><strong>$msgErro</strong></p>" ?>
                    <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
                    <div class="box_button">
                        <a class="button vermelho" href="index.php">Voltar</a>
                        <button type="submit" class="verde">Cadastrar sala</button>
                    </div>
                </section>
            </form>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>
