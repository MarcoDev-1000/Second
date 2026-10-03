<nav>
    <ul class="nav_list">
        <li class="nav_item <?php if (basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>">
            <a class="nav_link" href="index.php">
                <i class="fa-solid fa-house"></i>
                <span class="item_descricao">Início</span>
            </a>
        </li>
        <li class="nav_item" <?php if (basename($_SERVER['PHP_SELF']) == 'calendario.php') echo 'active'; ?>">
            <a class="nav_link" href="">
                <i class="fa-regular fa-calendar"></i>
                <span class="item_descricao">Calendário</span>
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