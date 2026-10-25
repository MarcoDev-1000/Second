<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

$sql = "SELECT u.nome,
               s.nome_set,
               u.email,
               u.status,
               u.tel,
               u.adm_permissao
        FROM usuarios u
        INNER JOIN setores s ON u.id_setor = s.id_setor
        WHERE u.id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['id_usuario']);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if ($usuario['status'] == 1) {
    $color_status = 'status verde';
    $usuario['status'] = 'Ativo';
} else {
    $color_status = 'status vermelho';
    $usuario['status'] = 'Inativo';
}

if ($usuario['adm_permissao'] == 1) {
    $color_adm = 'status verde';
    $usuario['adm_permissao'] = 'Sim';
} else {
    $color_adm = 'status vermelho';
    $usuario['adm_permissao'] = 'Não';
}

$_SESSION['index'] = 'adm';

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/pag_styleperfil.css?v=<?php echo time() ?>">
</head>

<body>
    <?php include("../../includes/header.php"); ?>
    <?php include("../../includes/nav_adm.php"); ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Perfil do usuário</h2>
                <p>Consulte e edite as suas informações pessoais</p>
            </div>
        </section>

        <section class="perfil_menu_pag">
            <div class="perfil-actions" aria-label="Opções do perfil">
                <button
                    type="button"
                    class="button perfil-button perfil-button-primary"
                    data-section="perfil-informacoes"
                    aria-controls="perfil-informacoes"
                    aria-selected="true">
                    <i class="fa-regular fa-user"></i>
                    <span>Meu perfil</span>
                </button>

                <button
                    type="button"
                    class="button perfil-button perfil-button-secondary"
                    data-section="perfil-editar"
                    aria-controls="perfil-editar"
                    aria-selected="false">
                    <i class="fa-regular fa-pen-to-square"></i>
                    <span>Editar perfil</span>
                </button>

                <button
                    type="button"
                    class="button perfil-button perfil-button-secondary"
                    data-section="perfil-senha"
                    aria-controls="perfil-senha"
                    aria-selected="false">
                    <i class="fa-solid fa-key"></i>
                    <span>Alterar senha</span>
                </button>
            </div>

            <section id="perfil-informacoes" class="perfil-secao">

                <div class="perfil_banner_pag">
                    <div class="perfil_foto">
                        <img
                            class="perfil-avatar_pag"
                            src="../../img/avatar.webp"
                            alt="Foto de perfil do usuário">
                    </div>

                    <div class="perfil-identificacao">
                        <h3>
                            <?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>

                <div class="perfil-content">
                    <h4 class="perfil-section-title">Informações pessoais</h4>

                    <div class="perfil-info">
                        <div class="perfil-item">
                            <span class="perfil-label">Nome completo</span>
                            <p><?= htmlspecialchars($usuario['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                        </div>

                        <div class="perfil-item">
                            <span class="perfil-label">E-mail</span>
                            <p><?= htmlspecialchars($usuario['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                        </div>

                        <div class="perfil-item">
                            <span class="perfil-label">Setor</span>
                            <p><?= htmlspecialchars($usuario['nome_set'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                        </div>

                        <div class="perfil-item">
                            <span class="perfil-label">Telefone</span>
                            <p><?= htmlspecialchars($usuario['tel'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>

                    <hr class="perfil-divider">

                    <h4 class="perfil-section-title">Acesso e permissões</h4>

                    <div class="perfil-info perfil-info-status">
                        <div class="perfil-item">
                            <span class="perfil-label">Permissão de administrador</span>
                            <p class="<?= htmlspecialchars($color_adm, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars((string) $usuario['adm_permissao'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>

                        <div class="perfil-item">
                            <span class="perfil-label">Status da conta</span>
                            <p class="<?= htmlspecialchars($color_status, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars((string) $usuario['status'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="perfil-editar" class="perfil-secao" hidden>
                <div class="perfil-content">
                    <h4 class="perfil-section-title">Editar perfil</h4>
                    <p>Atualize suas informações pessoais abaixo.</p>

                    <form action="../../script/edit/editar_perfil.php" method="POST">
                        <div class="perfil-info">

                            <div class="perfil-item">
                                <label class="perfil-label" for="editar-nome">
                                    Nome completo
                                </label>

                                <input
                                    type="text"
                                    id="editar-nome"
                                    name="nome"
                                    value="<?= htmlspecialchars($usuario['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    maxlength="150"
                                    autocomplete="name"
                                    required>
                            </div>

                            <div class="perfil-item">
                                <label class="perfil-label" for="editar-email">
                                    E-mail
                                </label>

                                <input
                                    type="email"
                                    id="editar-email"
                                    name="email"
                                    value="<?= htmlspecialchars($usuario['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    maxlength="254"
                                    autocomplete="email"
                                    required>
                            </div>

                            <div class="perfil-item">
                                <label class="perfil-label" for="editar-telefone">
                                    Telefone
                                </label>

                                <input
                                    type="tel"
                                    id="editar-telefone"
                                    name="tel"
                                    value="<?= htmlspecialchars($usuario['tel'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    maxlength="20"
                                    autocomplete="tel">
                            </div>

                        </div>
                        <br>
                        <div class="perfil-actions">
                            <button type="submit" class="button perfil-button perfil-button-primary">
                                Salvar alterações
                            </button>

                            <button
                                type="button"
                                class="button perfil-button perfil-button-secondary"
                                data-section="perfil-informacoes">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <section id="perfil-senha" class="perfil-secao" hidden>
                <div class="perfil-content">
                    <h4 class="perfil-section-title">Alterar senha</h4>
                    <p>Informe sua senha atual e escolha uma nova senha.</p>

                    <form action="../../script/edit/alterar_senha.php" method="POST">
                        <div class="perfil-info">

                            <div class="perfil-item">
                                <label class="perfil-label" for="senha-atual">
                                    Senha atual
                                </label>

                                <input
                                    type="password"
                                    id="senha-atual"
                                    name="senha_atual"
                                    autocomplete="current-password"
                                    value="<?= htmlspecialchars($_SESSION['edit_senha']['senha-atual'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    required>
                            </div>

                            <div class="perfil-item">
                                <label class="perfil-label" for="senha-nova">
                                    Nova senha
                                </label>

                                <input
                                    type="password"
                                    id="senha-nova"
                                    name="senha_nova"
                                    autocomplete="new-password"
                                    minlength="8"
                                    value="<?= htmlspecialchars($_SESSION['edit_senha']['senha-nova'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    required>
                                <small>A sua nova senha não pode ser igual a sua senha atual</small>
                            </div>

                            <div class="perfil-item">
                                <label class="perfil-label" for="senha-confirmacao">
                                    Confirmar nova senha
                                </label>

                                <input
                                    type="password"
                                    id="senha-confirmacao"
                                    name="confirmar_senha"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required>
                            </div>

                        </div>
                        <br>
                        <div class="perfil-actions">
                            <button type="submit" class="button perfil-button perfil-button-primary">
                                Alterar senha
                            </button>

                            <button
                                type="button"
                                class="button perfil-button perfil-button-secondary"
                                data-section="perfil-informacoes">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </section>

    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const secoes = document.querySelectorAll(".perfil-secao");
            const botoes = document.querySelectorAll("[data-section]");

            function abrirSecao(idSecao) {
                const secaoSelecionada = document.getElementById(idSecao);

                if (!secaoSelecionada || !secaoSelecionada.classList.contains("perfil-secao")) {
                    return;
                }

                secoes.forEach((secao) => {
                    secao.hidden = true;
                });

                secaoSelecionada.hidden = false;

                botoes.forEach((botao) => {
                    const selecionado = botao.dataset.section === idSecao;

                    botao.setAttribute("aria-selected", String(selecionado));

                    if (botao.closest(".perfil-actions")) {
                        botao.classList.toggle("perfil-button-primary", selecionado);
                        botao.classList.toggle("perfil-button-secondary", !selecionado);
                    }
                });
            }
            botoes.forEach((botao) => {
                botao.addEventListener("click", () => {
                    abrirSecao(botao.dataset.section);
                });
            });
            abrirSecao("perfil-informacoes");
        });
    </script>
</body>

</html>