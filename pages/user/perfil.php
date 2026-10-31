<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/imagens_perfil.php";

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

// Identifica o usuário pela sessão, nunca pelo ID enviado pelo formulário.
$idUsuario = (int) $_SESSION['id_usuario'];

if (empty($_SESSION['csrf_perfil'])) {
    $_SESSION['csrf_perfil'] = bin2hex(random_bytes(32));
}

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_perfil'], $token)) {
        $mensagem = "Solicitação inválida. Atualize a página e tente novamente.";
        $tipoMensagem = "erro";
    } elseif (isset($_POST['alterar_foto'])) {

        $resultado = img_perfil_salvar(
            $conn,
            $idUsuario,
            $_FILES['foto_perfil'] ?? []
        );

        $mensagem = $resultado['mensagem'];
        $tipoMensagem = $resultado['sucesso'] ? "sucesso" : "erro";
    } elseif (isset($_POST['remover_foto'])) {

        $resultado = img_perfil_remover($conn, $idUsuario);

        $mensagem = $resultado['mensagem'];
        $tipoMensagem = $resultado['sucesso'] ? "sucesso" : "erro";
    }
}

$stmt = $conn->prepare('SELECT foto_perfil FROM usuarios WHERE id_usuario = ?');
$stmt->bind_param('i', $idUsuario);
$stmt->execute();
$stmt->bind_result($fotoPerfil);
$stmt->fetch();
$stmt->close();

$_SESSION['index'] = 'user';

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
    <?php include("../../includes/nav_user.php"); ?>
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
                    <br>
                    <div class="perfil-foto">
                        <img
                            id="preview-foto-perfil"
                            src="<?= htmlspecialchars(img_perfil_url($fotoPerfil), ENT_QUOTES, 'UTF-8') ?>"
                            alt="Foto de perfil">

                        <form method="POST" enctype="multipart/form-data">
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_perfil'], ENT_QUOTES, 'UTF-8') ?>">

                            <label for="foto_perfil">Escolher nova foto</label>

                            <input
                                type="file"
                                name="foto_perfil"
                                id="foto_perfil"
                                accept="image/jpeg,image/png,image/webp"
                                required>

                            <button type="submit" class="verde" name="alterar_foto">
                                Alterar foto
                            </button>
                        </form>

                        <?php if (!empty($fotoPerfil)): ?>
                            <form method="POST" onsubmit="return confirm('Deseja realmente remover sua foto de perfil?');">
                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_perfil'], ENT_QUOTES, 'UTF-8') ?>">

                                <button type="submit" class="vermelho" name="remover_foto">
                                    Remover foto
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($mensagem)): ?>
                        <p class="<?= htmlspecialchars($tipoMensagem) ?>">
                            <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                    <br><br>
                    <form action="editar_perfil.php" method="POST">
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

                    <form action="alterar_senha.php" method="POST">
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


        document.addEventListener("DOMContentLoaded", () => {

            const inputFoto = document.getElementById("foto_perfil");
            const previewFoto = document.getElementById("preview-foto-perfil");

            if (!inputFoto || !previewFoto) {
                return;
            }

            let imagemTemporaria = null;

            inputFoto.addEventListener("change", () => {

                const arquivo = inputFoto.files[0];

                if (!arquivo) {
                    return;
                }

                // Verifica se o arquivo é uma imagem.
                if (!arquivo.type.startsWith("image/")) {
                    alert("Selecione um arquivo de imagem válido.");
                    inputFoto.value = "";
                    return;
                }

                // Libera a URL temporária anterior.
                if (imagemTemporaria) {
                    URL.revokeObjectURL(imagemTemporaria);
                }

                // Cria uma prévia local da imagem.
                imagemTemporaria = URL.createObjectURL(arquivo);

                previewFoto.src = imagemTemporaria;
            });

        });
    </script>
</body>

</html>