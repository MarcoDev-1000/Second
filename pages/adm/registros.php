<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

$tiposPermitidos = [
    'usuarios',
    'setores',
    'salas',
    'equipamentos'
];

$tipo = $_GET['tipo'] ?? 'usuarios';

if (!in_array($tipo, $tiposPermitidos, true)) {
    $tipo = 'usuarios';
}

$pesquisa = trim($_GET['pesquisa'] ?? '');
$termo = "%{$pesquisa}%";

function e($valor): string
{
    return htmlspecialchars(
        (string)($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
$config = [
    'usuarios' => [
        'titulo' => 'Usuários',
        'placeholder' => 'Nome, e-mail ou setor',
        'colunas' => ['Usuário', 'Setor', 'Status', 'Ações'],
        'consulta' => "
            SELECT
                u.id_usuario AS id,
                u.nome AS nome,
                u.email AS detalhe,
                s.nome_set AS setor,
                u.status AS status
            FROM usuarios u
            INNER JOIN setores s
                ON u.id_setor = s.id_setor
            WHERE u.nome LIKE ?
               OR u.email LIKE ?
               OR s.nome_set LIKE ?
            ORDER BY u.nome
        ",
        'campos' => ['nome', 'detalhe', 'setor', 'status'],
        'editar' => 'cad_usuario.php',
        'excluir' => '../../script/delete/excluir_usuario.php',
        'cadastro' => 'cad_usuario.php'
    ],

    'setores' => [
        'titulo' => 'Setores',
        'placeholder' => 'Pesquisar setor',
        'colunas' => ['Setor', 'Status', 'Ações'],
        'consulta' => "
            SELECT
                id_setor AS id,
                nome_set AS nome,
                status_set AS status
            FROM setores
            WHERE nome_set LIKE ?
            ORDER BY nome_set
        ",
        'campos' => ['nome', 'status'],
        'editar' => 'cad_setor.php',
        'excluir' => '../../script/delete/excluir_setor.php',
        'cadastro' => 'cad_setor.php'
    ],

    'salas' => [
        'titulo' => 'Salas',
        'placeholder' => 'Nome, número ou descrição',
        'colunas' => ['Sala', 'Capacidade', 'Descrição', 'Ações'],
        'consulta' => "
            SELECT
                id_sala AS id,
                nome_sala AS nome,
                numero,
                capacidade,
                descricao
            FROM salas
            WHERE nome_sala LIKE ?
               OR CAST(numero AS CHAR) LIKE ?
               OR descricao LIKE ?
            ORDER BY nome_sala
        ",
        'campos' => ['nome', 'numero', 'capacidade', 'descricao'],
        'editar' => 'cad_sala.php',
        'excluir' => '../../script/delete/excluir_sala.php',
        'cadastro' => 'cad_sala.php'
    ],

    'equipamentos' => [
        'titulo' => 'Equipamentos',
        'placeholder' => 'Nome, categoria ou especificações',
        'colunas' => ['Equipamento', 'Categoria', 'Status', 'Ações'],
        'consulta' => "
            SELECT
                id_equip AS id,
                nome_equip AS nome,
                categ AS categoria,
                espec AS especificacoes,
                status_equip AS status
            FROM equipamentos
            WHERE nome_equip LIKE ?
               OR categ LIKE ?
               OR espec LIKE ?
            ORDER BY nome_equip
        ",
        'campos' => [
            'nome',
            'categoria',
            'especificacoes',
            'status'
        ],
        'editar' => 'cad_equipamento.php',
        'excluir' => '../../script/delete/excluir_equipamento.php',
        'cadastro' => 'cad_equipamento.php'
    ]
];

$pagina = $config[$tipo];

$stmt = $conn->prepare($pagina['consulta']);

if (!$stmt) {
    error_log("Erro ao preparar consulta de gerenciamento: " . $conn->error);
    http_response_code(500);
    exit("Não foi possível carregar os registros.");
}

$quantidadeParametros = substr_count($pagina['consulta'], '?');

if ($quantidadeParametros > 0) {
    $parametros = array_fill(0, $quantidadeParametros, $termo);

    $stmt->bind_param(
        str_repeat('s', $quantidadeParametros),
        ...$parametros
    );
}

if (!$stmt->execute()) {
    error_log("Erro ao consultar registros: " . $stmt->error);
    http_response_code(500);
    exit("Não foi possível carregar os registros.");
}

$result = $stmt->get_result();

function renderizarLinha(string $tipo, array $registro): void
{
    $id = (int)$registro['id'];

    echo "<tr class='body_content'>";

    switch ($tipo) {
        case 'usuarios':
            echo "<td><strong>" . e($registro['nome']) . "</strong>";
            echo "<br><small>" . e($registro['detalhe']) . "</small></td>";

            echo "<td>" . e($registro['setor']) . "</td>";

            renderizarStatus($registro['status'], 'Ativo', 'Inativo');
            break;

        case 'setores':
            echo "<td><strong>" . e($registro['nome']) . "</strong></td>";

            renderizarStatus($registro['status'], 'Ativo', 'Inativo');
            break;

        case 'salas':
            echo "<td><strong>" . e($registro['nome']) . "</strong>";
            echo "<br><small>Número: " . e($registro['numero']) . "</small></td>";

            echo "<td>" . e($registro['capacidade']) . "</td>";
            echo "<td>" . e($registro['descricao']) . "</td>";
            break;

        case 'equipamentos':
            echo "<td><strong>" . e($registro['nome']) . "</strong>";
            echo "<br><small>" . e($registro['especificacoes']) . "</small></td>";

            echo "<td>" . e($registro['categoria']) . "</td>";

            renderizarStatus(
                $registro['status'],
                'Ativo',
                'Inativo'
            );
            break;
    }

    echo "<td class='acoes'>";
    echo "<a class='button action edit' href='"
        . e($GLOBALS['pagina']['editar'])
        . "?id={$id}' aria-label='Editar registro'>";

    echo "<i class='fa-regular fa-pen-to-square'></i></a>";

    echo "<a class='button action del' href='"
        . e($GLOBALS['pagina']['excluir'])
        . "?id={$id}' aria-label='Excluir registro' ";
    echo "onclick=\"return confirm('Deseja excluir este registro?')\">";

    echo "<i class='fa-regular fa-trash-can'></i></a>";
    echo "</td>";

    echo "</tr>";
}

function renderizarStatus($valor, string $ativo, string $inativo): void
{
    $statusAtivo = ((int)$valor === 1);

    $classe = $statusAtivo
        ? 'status verde'
        : 'status vermelho';

    $texto = $statusAtivo ? $ativo : $inativo;

    echo "<td><span class='{$classe}'>" . e($texto) . "</span></td>";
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
    <link rel="stylesheet" href="../../css/pag_usuarioadm.css?v=<?= time() ?>">
</head>

<body>
    <?php include __DIR__ . "/../../includes/header.php"; ?>
    <?php include __DIR__ . "/../../includes/nav_adm.php"; ?>
    <main>
        <div class="gerenciar_header">
            <div>
                <h2>Gerenciar registros</h2>
                <p>Consulte, edite e organize os registros do sistema.</p>
            </div>
            <a class="button btn_cadastrar"
                href="<?= e($pagina['cadastro']) ?>">
                <i class="fa-solid fa-plus"></i>
                Cadastrar <?= e(rtrim($pagina['titulo'], 's')) ?>
            </a>
        </div>

        <div class="gerenciar_nav" aria-label="Categorias de cadastro">

            <?php
            $icones = [
                'usuarios' => 'fa-users',
                'setores' => 'fa-building',
                'salas' => 'fa-door-open',
                'equipamentos' => 'fa-desktop'
            ];

            foreach ($tiposPermitidos as $categoria):
                $selecionado = ($tipo === $categoria);
            ?>

                <a
                    href="?tipo=<?= e($categoria) ?>"
                    class="gerenciar_tab <?= $selecionado ? 'selecionado' : '' ?>"
                    <?= $selecionado ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid <?= e($icones[$categoria]) ?>"></i>
                    <?= e($config[$categoria]['titulo']) ?>
                </a>

            <?php endforeach; ?>

        </div>

        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <div>
                    <h3><?= e($pagina['titulo']) ?></h3>
                    <p>Registros cadastrados nesta categoria.</p>
                </div>
            </div>

            <form method="get" class="gerenciar_pesquisa">
                <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
                <label class="barra_pesquisa">
                    <button type="submit" class="btn_buscar">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="search" name="pesquisa" placeholder="<?= e($pagina['placeholder']) ?>" value="<?= e($pesquisa) ?>">
                </label>
            </form>

            <div class="table_responsiva">
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($pagina['colunas'] as $coluna): ?>
                                <th scope="col"><?= e($coluna) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($result->num_rows > 0): ?>

                            <?php while ($registro = $result->fetch_assoc()): ?>
                                <?php renderizarLinha($tipo, $registro); ?>
                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="<?= count($pagina['colunas']) ?>"
                                    class="sem_registros">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>Nenhum registro encontrado.</p>
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

    </main>

    <?php include __DIR__ . "/../../includes/mensagem.php"; ?>
    <?php include __DIR__ . "/../../includes/script.php"; ?>

</body>

</html>