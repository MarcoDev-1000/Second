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
    <title>Cadastro de usuários - Firjan</title>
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
                <h2>Cadastro de usuários</h2>
                <p>Cadastre novos usuários no sistema.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Dados do usuário</h3>
                <p>Preencha as informações necessárias para realizar o cadastro.</p>
            </div>

            <form action="" method="POST">
                <section>
                    <h3>Dados pessoais</h3>
                    <div>
                        <label for="nome">Nome do usuário:</label>
                        <input
                            type="text"
                            name="nome"
                            id="nome"
                            placeholder="Digite o nome completo"
                            pattern="[A-Za-zÀ-ÿ\s]+"
                            title="O seu nome não deve conter números e caracteres especiais"
                            autocomplete="name"
                            value="<?= e($nome ?? '') ?>"
                            required>
                    </div>

                    <div>
                        <label for="email">E-mail:</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="exemplo@empresa.com"
                            autocomplete="email"
                            value="<?= e($email ?? '') ?>"
                            required>
                    </div>

                    <?php if (isset($msgErro_email)): ?>
                        <p class="msg_erro">
                            <strong><?= e($msgErro_email) ?></strong>
                        </p>
                    <?php endif; ?>

                    <div>
                        <label for="setor">Setor:</label>

                        <select name="id_setor" id="setor" required>
                            <option value="">Selecione o setor</option>

                            <?php
                            $sql_set = "SELECT id_setor, nome_set FROM setores WHERE status_set <> 0 ORDER BY nome_set ASC";
                            $result_set = $conn->query($sql_set);

                            while ($row = $result_set->fetch_assoc()) {
                                $id_setor = (int) $row['id_setor'] ?? 0;
                                $nomeSetor = e($row['nome_set']);
                                if (isset($id_setor) || $id_setor == $id_setor) {
                                    $select = 'selected';
                                } else {
                                    $select = '';
                                }

                                echo "<option value='{$id_setor}'>{$nomeSetor}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </section>

                <section>
                    <h3>Permissões e acesso</h3>

                    <div>
                        <label for="adm">Administrador:</label>
                        <select name="adm" id="adm" required>
                            <option value="0" <?= $adm ?? 0 == 0 ? 'selected' : '' ?>>Não</option>
                            <option value="1" <?= $adm ?? 0 == 1 ? 'selected' : '' ?>>Sim</option>
                        </select>
                    </div>

                    <div>
                        <label for="senha">Senha:</label>
                        <input
                            type="password"
                            name="senha"
                            id="senha"
                            placeholder="Crie uma senha"
                            minlength="8"
                            pattern=".*[A-Za-z].*"
                            title="A senha deve conter pelo menos uma letra"
                            required>
                    </div>

                    <input type="hidden" name="status">

                </section>

                <section>
                    <label for="enviar_email">Você deseja que o usuário a ser cadastrado seja informado via email sobre o seu cadastro?</label>
                    <select name="enviar_email" id="enviar_email">
                        <option value="1">Sim</option>
                        <option value="0">Não</option>
                    </select>
                </section>

                <?php if (isset($msgErro)): ?>
                    <p class="msg_erro">
                        <strong><?= e($msgErro) ?></strong>
                    </p>
                <?php endif; ?>

                <?php if (isset($msgOk)): ?>
                    <p class="msg_ok">
                        <strong><?= e($msgOk) ?></strong>
                    </p>
                <?php endif; ?>
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde">Cadastrar usuário</button>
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
                "../../script/create/novo_usuario.php"
            );

            if (!resposta.ok) {
                throw new Error("Não foi possível cadastrar o usuario.");
            }

            return await resposta.json();

        }, "Cadastrando usuario...");
    </script>
</body>

</html>