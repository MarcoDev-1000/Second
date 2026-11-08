<?php
require_once __DIR__ . "/../script/buscar_user.php";
require_once __DIR__ . '/../script/imagens_perfil.php';
?>
<nav>
    <ul class="nav_list">
        <a href="perfil.php" title="Perfil do usuário" class="perfil">
            <img class="foto_perfil" src="<?= htmlspecialchars(img_perfil_url($_SESSION['foto_perfil'] ?? null) . '?v=' . ($_SESSION['foto_versao_foto'] ?? time()), ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil do usuário">
            <div class="item_descricao descricao_perfil">
                <span class="nome_perfil"><?php echo htmlspecialchars($_SESSION['nome'], ENT_QUOTES, "UTF-8") ?></span>
                <p class="setor_perfil"><?php echo htmlspecialchars($_SESSION['nome_set'], ENT_QUOTES, "UTF-8") ?></p>
            </div>
        </a>
        <li class="nav_item <?php if (basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>">
            <a class="nav_link" href="index.php">
                <i class="fa-solid fa-house"></i>
                <span class="item_descricao">Início</span>
            </a>
        </li>
        <li class="nav_item <?php if (basename($_SERVER['PHP_SELF']) == 'minha_agenda.php') echo 'active'; ?>">
            <a class="nav_link" href="minha_agenda.php">
                <i class="fa-regular fa-rectangle-list"></i>
                <span class="item_descricao">Meus agendamentos</span>
            </a>
        </li>
        <li class="nav_item <?php if (basename($_SERVER['PHP_SELF']) == 'calendario.php') echo 'active'; ?>">
            <a class="nav_link" href="calendario.php">
                <i class="fa-regular fa-calendar"></i>
                <span class="item_descricao">Calendário</span>
            </a>
        </li>
        <li class="nav_item <?php if (basename($_SERVER['PHP_SELF']) == 'registros.php') echo 'active'; ?>">
            <a class="nav_link" href="registros.php">
                <i class="fa-regular fa-folder"></i>
                <span class="item_descricao">Registros</span>
            </a>
        </li>
        <li class="nav_item <?php if (basename($_SERVER['PHP_SELF']) == 'relatorios.php') echo 'active'; ?>">
            <a class="nav_link" href="relatorios.php">
                <i class="fa-regular fa-file"></i>
                <span class="item_descricao">Relatórios</span>
            </a>
        </li>
        <li class="nav_item <?php if (basename($_SERVER['PHP_SELF']) == 'configuracao.php') echo 'active'; ?>">
            <a class="nav_link" href="configuracao.php">
                <i class="fa-solid fa-gear"></i>
                <span class="item_descricao">Configurações</span>
            </a>
        </li>

    </ul>
    <ul class="nav_list">
        <hr>
        <li class="nav_item">
            <a class="nav_link" href="../../script/logout.php" onclick="return confirm('Você tem certeza que deseja sair?')">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span class="item_descricao">Sair</span>
            </a>
        </li>
    </ul>
</nav>