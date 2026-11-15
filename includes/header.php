<?php

require_once __DIR__ . "/../script/buscar_user.php";
require_once __DIR__ . '/../script/imagens_perfil.php';
require_once __DIR__ . '/../script/funcoes.php';

if (empty($_SESSION['csrf_google_disconnect'])) {
    $_SESSION['csrf_google_disconnect'] = bin2hex(random_bytes(32));
}

$mensagensGoogle = [
    'desconectado' => 'Conta Google desconectada com sucesso.',
    'desconectado_local' => 'Conta desconectada do Second, mas não foi possível confirmar a revogação no Google.',
    'ja_desconectado' => 'Não existe uma conta Google conectada.'
];

$estadoGoogle = $_GET['google'] ?? '';

if (isset($mensagensGoogle[$estadoGoogle])) {
    echo '<p role="status">' .
        htmlspecialchars($mensagensGoogle[$estadoGoogle], ENT_QUOTES, 'UTF-8') .
        '</p>';
}

$nomeUsuario = $_SESSION['nome'] ?? 'Usuário';
$linkEditarPerfil = 'perfil.php';
$linkGoogle = '../../script/google_login.php';
$sql_google = "SELECT id_usuario FROM google_contas WHERE id_usuario = ? LIMIT 1";
$stmt = $conn->prepare($sql_google);
$stmt->bind_param("i", $_SESSION['id_usuario']);
$stmt->execute();
$result_google = $stmt->get_result();
if ($result_google->num_rows > 0) {
    $clss_status = "verde";
    $status_google = "Conectado";
} else {
    $clss_status = "vermelho";
    $status_google = "Não conectado";
}
?>
<header>
    <div>
        <a href="../user/index.php">
            <img src="../../img/firjansenai.png" class="logo" alt="Firjan logo and wordmark in red and white, positioned at the top of the page as the primary brand mark. The logo includes a stylized abstract emblem and the word FIRJAN in bold letters. The wider environment is a clean website header on a white background, with a calm and professional tone.">
        </a>
    </div>
    <div class="header_perfil">
        <button type="button" class="perfil_toggle" id="perfilToggle" aria-expanded="false" aria-controls="perfilMenu">
            <span class="perfil_avatar">
                <img class="foto_perfil" src="<?= htmlspecialchars(img_perfil_url($_SESSION['foto_perfil'] ?? null) . '?v=' . ($_SESSION['foto_versao_foto'] ?? time()), ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil do usuário">
            </span>
            <span class="perfil_nome">
                <?= htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8') ?>
            </span>
            <i class="fa-solid fa-chevron-down perfil_seta"></i>
        </button>
        <div class="perfil_menu" id="perfilMenu" hidden>
            <div class="perfil_menu_cabecalho">
                <strong>
                    <?= htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8') ?>
                </strong>
                <small>Gerencie sua conta</small>
            </div>
            <a href="<?= htmlspecialchars($linkEditarPerfil, ENT_QUOTES, 'UTF-8') ?>">
                <i class="fa-solid fa-user-pen"></i>
                <span class="titulo">Editar perfil</span>
            </a>
            <?php if ($status_google == "Não conectado"): ?>
                <a class="link_google" href="<?= htmlspecialchars($linkGoogle, ENT_QUOTES, 'UTF-8') ?>">
                    <div>
                        <i class="fa-brands fa-google"></i>
                        <span class="titulo">Conectar Google Calendar</span>
                    </div>
                    <span class="status <?= $clss_status ?>"><?= $status_google ?></span>
                </a>
            <?php else: ?>
                <a class="link_google">
                    <form id="desconectar_google" action="../../script/google_desconectar.php" method="POST" onsubmit="return confirm('Deseja desconectar sua conta Google do Second?');">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_google_disconnect']) ?>">
                        <button type="submit">
                            <i class="fa-solid fa-link-slash"></i>
                            <span>Desconectar Google Calendar</span>
                        </button>
                    </form>
                    <span class="status <?= $clss_status ?>"><?= $status_google ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggle = document.getElementById("perfilToggle");
        const menu = document.getElementById("perfilMenu");

        if (!toggle || !menu) return;

        function fecharMenu() {
            menu.hidden = true;
            toggle.setAttribute("aria-expanded", "false");
        }

        toggle.addEventListener("click", function() {
            const vaiAbrir = menu.hidden;

            menu.hidden = !vaiAbrir;
            toggle.setAttribute("aria-expanded", String(vaiAbrir));
        });

        document.addEventListener("click", function(event) {
            if (!toggle.contains(event.target) && !menu.contains(event.target)) {
                fecharMenu();
            }
        });

        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                fecharMenu();
                toggle.focus();
            }
        });
    });
</script>