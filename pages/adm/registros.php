<?php

require_once __DIR__ . "/../../script/verifica_adm.php";
require_once __DIR__ . "/../../script/conexao.php";

$tiposPermitidos = ['usuarios', 'setores', 'salas', 'equipamentos'];

$tipo = $_GET['tipo'] ?? $_POST['tipo'] ?? 'usuarios';

if (!in_array($tipo, $tiposPermitidos, true)) {
    $tipo = 'usuarios';
}

if (empty($_SESSION['csrf_gerenciar'])) {
    $_SESSION['csrf_gerenciar'] = bin2hex(random_bytes(32));
}

function e(string $valor): string
{

    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$config = [

    'usuarios' => [

        'titulo' => 'Usuários',
        'cadastroLabel' => 'Usuário',
        'cadastro' => 'cad_usuario.php'
    ],

    'setores' => [

        'titulo' => 'Setores',
        'cadastroLabel' => 'Setor',
        'cadastro' => 'cad_setor.php'

    ],

    'salas' => [

        'titulo' => 'Salas',
        'cadastroLabel' => 'Sala',
        'cadastro' => 'cad_sala.php'

    ],

    'equipamentos' => [

        'titulo' => 'Equipamentos',
        'cadastroLabel' => 'Equipamento',
        'cadastro' => 'cad_equip.php'

    ]
];

function redirecionarComMensagem(string $tipo, string $status, string $mensagem): never
{
    header('Location: ?tipo=' . rawurlencode($tipo) . '&' . $status . '=' . rawurlencode($mensagem));
    exit;
}

$pagina = $config[$tipo] ?? $config['usuarios'];

function renderizarStatus(int $valor, string $ativo, string $inativo): void
{
    $statusAtivo = ((int)$valor === 1);
    $classe = $statusAtivo ? 'status verde' : 'status vermelho';
    $texto = $statusAtivo ? $ativo : $inativo;
    echo "<td><span class='" . e($classe) . "'>" . e($texto) . "</span></td>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pagina['titulo']) ?> - Firjan</title>
    <?php include __DIR__ . "/../../includes/style.php"; ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../../css/pag_registrosadm.css?v=<?= time() ?>">
</head>

<body>
    <?php include __DIR__ . "/../../includes/header.php"; ?>
    <?php include __DIR__ . "/../../includes/nav_adm.php"; ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Gerenciar registros</h2>
                <p>Consulte, edite e organize os registros do sistema.</p>
            </div>

            <a class="button btn_cadastrar" href="<?= e($pagina['cadastro']) ?>">
                <i class="fa-solid fa-plus"></i>
                Cadastrar <?= e($pagina['cadastroLabel']) ?>
            </a>
        </section>
        <section class="gerenciar_nav" role="navigation" aria-label="Categorias de cadastro">

            <?php
            $icones = ['usuarios' => 'fa-users', 'setores' => 'fa-building', 'salas' => 'fa-door-open', 'equipamentos' => 'fa-desktop'];
            foreach ($tiposPermitidos as $categoria):
                $selecionado = ($tipo === $categoria);
            ?>
                <a href="?tipo=<?= e($categoria) ?>" class="gerenciar_tab <?= $selecionado ? 'selecionado' : '' ?>" <?= $selecionado ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid <?= e($icones[$categoria]) ?>"></i>
                    <?= e($config[$categoria]['titulo']) ?>
                </a>
            <?php endforeach; ?>
        </section>

        <section class="gerenciar_conteudo">

            <?php
            $arquivoTabela = __DIR__ . '/../../includes/tabelas/tabela_' . $tipo . '.php';
            if (is_file($arquivoTabela)) {
                include $arquivoTabela;
            } else {
                echo '<p class="sem_registros">Tabela não encontrada.</p>';
            }
            ?>

        </section>

    </main>

    <?php include __DIR__ . "/../../includes/modais/modal_usuario.php"; ?>
    <?php include __DIR__ . "/../../includes/modais/modal_setor.php"; ?>
    <?php include __DIR__ . "/../../includes/modais/modal_sala.php"; ?>
    <?php include __DIR__ . "/../../includes/modais/modal_equipamento.php"; ?>
    <?php include __DIR__ . "/../../includes/modais/modal_sala_equip.php"; ?>

    <?php include __DIR__ . "/../../includes/mensagem.php"; ?>
    <?php include __DIR__ . "/../../includes/script.php"; ?>
    <script src="../../script/modal_edicao.js?v=<?= time() ?>"></script>
    <script src="../../script/modal_equip_sala.js?v=<?= time() ?>"></script>
</body>

</html>