<header>
    <div>
        <span id="abrirMenu">&#x2630</span>
        <a href="../user/index.php">
            <img src="../../img/firjansenai.png" class="logo" alt="Firjan logo and wordmark in red and white, positioned at the top of the page as the primary brand mark. The logo includes a stylized abstract emblem and the word FIRJAN in bold letters. The wider environment is a clean website header on a white background, with a calm and professional tone.">
        </a>
    </div>
    <?php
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

    <div class="header_perfil">
        <button type="button" class="perfil_toggle" id="perfilToggle" aria-expanded="false" aria-controls="perfilMenu">
            <span class="perfil_avatar">
                <img class="foto_perfil" src="../../img/avatar.webp" alt="Foto de perfil do usuário">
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
            <a class="link_google" href="<?= htmlspecialchars($linkGoogle, ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <i class="fa-brands fa-google"></i>
                    <span class="titulo">Conectar ao Google</span>
                </div>
                <span class="status <?= $clss_status ?>"><?= $status_google ?></span>
            </a>
        </div>
    </div>
</header>