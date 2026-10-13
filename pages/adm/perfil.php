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
        <section class="gerenciar_header">
            <div>
                <h2>perfil do usuário</h2>
                <p>Consulte, edite e altere a senha da sua conta</p>
            </div>
        </section>
        <section class="perfil_menu_pag">
            <div class="perfil-actions">
                <a class="button perfil-button perfil-button-primary" href="editar_perfil.php">
                    <i class="fa-regular fa-pen-to-square"></i>
                    Editar perfil
                </a>

                <a class="button perfil-button perfil-button-secondary" href="alterar_senha.php">
                    <i class="fa-solid fa-key"></i>
                    Alterar senha
                </a>
            </div>
            <div class="perfil_banner_pag">
                <div class="perfil_foto">
                    <img class="perfil-avatar_pag" src="../../img/avatar.webp" alt="Foto de perfil do usuário">
                </div>
                <div class="perfil-identificacao">
                    <h3>
                        <?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?>
                    </h3>
                    <p>
                        <?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                </div>
            </div>

            <div class="perfil-content">
                <h4 class="perfil-section-title">Informações pessoais</h4>
                <div class="perfil-info">
                    <div class="perfil-item">
                        <span class="perfil-label">Nome completo</span>
                        <p>
                            <?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                    <div class="perfil-item">
                        <span class="perfil-label">E-mail</span>
                        <p>
                            <?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                    <div class="perfil-item">
                        <span class="perfil-label">Setor</span>
                        <p>
                            <?php echo htmlspecialchars($usuario['nome_set'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                    <div class="perfil-item">
                        <span class="perfil-label">Telefone</span>
                        <p>
                            <?php echo htmlspecialchars($usuario['tel'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
                <div class="perfil-divider"></div>
                <h4 class="perfil-section-title">Acesso e permissões</h4>
                <div class="perfil-info perfil-info-status">
                    <div class="perfil-item">
                        <span class="perfil-label">Permissão de administrador</span>
                        <p class="<?php echo $color_adm; ?>">
                            <?php echo htmlspecialchars($usuario['adm_permissao'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                    <div class="perfil-item">
                        <span class="perfil-label">Status da conta</span>
                        <p class="<?php echo $color_status; ?>">
                            <?php echo htmlspecialchars($usuario['status'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="perfil_nova_senha">

        </section>
        <section class="perfil_editar">

        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>