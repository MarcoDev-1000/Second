<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

$tiposPermitidos = ['usuarios', 'setores', 'salas', 'equipamentos'];
$tipo = $_GET['tipo'] ?? $_POST['tipo'] ?? 'usuarios';

if (!in_array($tipo, $tiposPermitidos, true)) {
    $tipo = 'usuarios';
}

$pesquisa = trim($_GET['pesquisa'] ?? '');
$termo = "%{$pesquisa}%";

if (empty($_SESSION['csrf_gerenciar'])) {
    $_SESSION['csrf_gerenciar'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_gerenciar'];

function e(string $valor): string
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$config = [
    'usuarios' => [
        'titulo' => 'Usuários',
        'cadastroLabel' => 'Usuário',
        'placeholder' => 'Nome, e-mail ou setor',
        'colunas' => ['Usuário', 'Setor', 'Status', 'Ações'],
        'consulta' => "
            SELECT u.id_usuario AS id, u.nome AS nome, u.email AS detalhe,
                   u.id_setor, u.tel, u.adm_permissao,
                   s.nome_set AS setor, u.status AS status
            FROM usuarios u
            INNER JOIN setores s ON u.id_setor = s.id_setor
            WHERE u.nome LIKE ? OR u.email LIKE ? OR s.nome_set LIKE ?
            ORDER BY u.nome
        ",
        'excluir' => '../../script/delete/excluir_usuario.php',
        'cadastro' => 'cad_usuario.php'
    ],
    'setores' => [
        'titulo' => 'Setores',
        'cadastroLabel' => 'Setor',
        'placeholder' => 'Pesquisar setor',
        'colunas' => ['Setor', 'Status', 'Ações'],
        'consulta' => "
            SELECT id_setor AS id, nome_set AS nome, status_set AS status
            FROM setores
            WHERE nome_set LIKE ?
            ORDER BY nome_set
        ",
        'excluir' => '../../script/delete/excluir_setor.php',
        'cadastro' => 'cad_setor.php'
    ],
    'salas' => [
        'titulo' => 'Salas',
        'cadastroLabel' => 'Sala',
        'placeholder' => 'Nome, número ou descrição',
        'colunas' => ['Sala', 'Capacidade', 'Descrição', 'Andar', 'Status', 'Ações'],
        'consulta' => "
            SELECT id_sala AS id, nome_sala AS nome, numero, andar, capacidade, descricao, status_sala AS status
            FROM salas
            WHERE nome_sala LIKE ? OR CAST(numero AS CHAR) LIKE ? OR descricao LIKE ?
            ORDER BY nome_sala
        ",
        'excluir' => '../../script/delete/excluir_sala.php',
        'cadastro' => 'cad_sala.php'
    ],
    'equipamentos' => [
        'titulo' => 'Equipamentos',
        'cadastroLabel' => 'Equipamento',
        'placeholder' => 'Nome, categoria ou especificações',
        'colunas' => ['Equipamento', 'Categoria', 'Status', 'Ações'],
        'consulta' => "
            SELECT id_equip AS id, nome_equip AS nome, categ AS categoria,
                   espec AS especificacoes, status_equip AS status
            FROM equipamentos
            WHERE nome_equip LIKE ? OR categ LIKE ? OR espec LIKE ?
            ORDER BY nome_equip
        ",
        'excluir' => '../../script/delete/excluir_equipamento.php',
        'cadastro' => 'cad_equip.php'
    ]
];

function redirecionarComMensagem(string $tipo, string $status, string $mensagem): never
{
    header('Location: ?tipo=' . rawurlencode($tipo) . '&' . $status . '=' . rawurlencode($mensagem));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'editar') {
    if (!hash_equals($_SESSION['csrf_gerenciar'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Token de segurança inválido. Atualize a página e tente novamente.');
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        redirecionarComMensagem($tipo, "erro", 'id_erro');
    }

    try {
        $stmtUpdate = null;
        switch ($tipo) {
            case 'usuarios':
                $nome = trim($_POST['nome'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $tel = trim($_POST['tel'] ?? '');
                $idSetor = filter_input(INPUT_POST, 'id_setor', FILTER_VALIDATE_INT);
                $adm = filter_input(INPUT_POST, 'adm_permissao', FILTER_VALIDATE_INT);
                $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);

                if (
                    $nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                    !$idSetor || !in_array($adm, [0, 1], true) ||
                    !in_array($status, [0, 1], true)
                ) {
                    redirecionarComMensagem($tipo, "erro", 'camp_usuario');
                }
                $stmtUpdate = $conn->prepare(
                    'UPDATE usuarios SET nome = ?, email = ?, tel = ?, id_setor = ?, adm_permissao = ?, status = ? WHERE id_usuario = ?'
                );
                $stmtUpdate->bind_param('sssiiii', $nome, $email, $tel, $idSetor, $adm, $status, $id);
                break;

            case 'setores':
                $nome = trim($_POST['nome'] ?? '');
                $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);
                if ($nome === '' || !in_array($status, [0, 1], true)) {
                    redirecionarComMensagem($tipo, "erro", 'camp_setor');
                }
                $stmtUpdate = $conn->prepare('UPDATE setores SET nome_set = ?, status_set = ? WHERE id_setor = ?');
                $stmtUpdate->bind_param('sii', $nome, $status, $id);
                break;

            case 'salas':
                $nome = trim($_POST['nome'] ?? '');
                $numero = (int)trim($_POST['numero'] ?? 0);
                $andar = (int)trim($_POST['andar'] ?? 0);
                $capacidade = filter_input(INPUT_POST, 'capacidade', FILTER_VALIDATE_INT);
                $descricao = trim($_POST['descricao'] ?? '');
                $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);

                if ($nome === '' || $numero === 0 || $andar < 0 || $capacidade === false || $capacidade === null || $capacidade < 0 || !in_array($status, [0, 1], true)) {
                    redirecionarComMensagem($tipo, "erro", 'camp_sala');
                }
                $stmtUpdate = $conn->prepare('UPDATE salas SET nome_sala = ?, numero = ?, andar = ?, capacidade = ?, descricao = ?, status_sala = ? WHERE id_sala = ?');
                $stmtUpdate->bind_param('siiisii', $nome, $numero, $andar, $capacidade, $descricao, $status, $id);
                break;

            case 'equipamentos':
                $nome = trim($_POST['nome'] ?? '');
                $categoria = trim($_POST['categoria'] ?? '');
                $especificacoes = trim($_POST['especificacoes'] ?? '');
                $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);
                if ($nome === '' || $categoria === '' || !in_array($status, [0, 1], true)) {
                    redirecionarComMensagem($tipo, "erro", 'camp_equip');
                }
                $stmtUpdate = $conn->prepare('UPDATE equipamentos SET nome_equip = ?, categ = ?, espec = ?, status_equip = ? WHERE id_equip = ?');
                $stmtUpdate->bind_param('sssii', $nome, $categoria, $especificacoes, $status, $id);
                break;
        }

        if (!$stmtUpdate || !$stmtUpdate->execute()) {
            error_log('Falha ao atualizar registro: ' . ($stmtUpdate ? $stmtUpdate->error : $conn->error));
            redirecionarComMensagem($tipo, "erro", 'edit_save');
        }

        redirecionarComMensagem($tipo, 'sucesso', 'edit');
    } catch (mysqli_sql_exception $ex) {
        error_log('Erro SQL ao atualizar registro: ' . $ex->getMessage());
        redirecionarComMensagem($tipo, 'erro', 'edit_bd');
    }
}

$pagina = $config[$tipo];

$stmt = $conn->prepare($pagina['consulta']);
if (!$stmt) {
    error_log('Erro ao preparar consulta de gerenciamento: ' . $conn->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}

$quantidadeParametros = substr_count($pagina['consulta'], '?');
if ($quantidadeParametros > 0) {
    $parametros = array_fill(0, $quantidadeParametros, $termo);
    $stmt->bind_param(str_repeat('s', $quantidadeParametros), ...$parametros);
}
if (!$stmt->execute()) {
    error_log('Erro ao consultar registros: ' . $stmt->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}
$result = $stmt->get_result();

$setoresAtivos = [];
if ($tipo === 'usuarios') {
    $resultadoSetores = $conn->query('SELECT id_setor, nome_set FROM setores ORDER BY nome_set');
    if ($resultadoSetores) {
        while ($setor = $resultadoSetores->fetch_assoc()) {
            $setoresAtivos[] = $setor;
        }
    }
}

function renderizarStatus(int $valor, string $ativo, string $inativo): void
{
    $statusAtivo = ((int)$valor === 1);
    $classe = $statusAtivo ? 'status verde' : 'status vermelho';
    $texto = $statusAtivo ? $ativo : $inativo;
    echo "<td><span class='" . e($classe) . "'>" . e($texto) . "</span></td>";
}

function renderizarLinha(string $tipo, array $registro, array $pagina): void
{
    $id = (int)$registro['id'];
    echo "<tr class='body_content'>";

    switch ($tipo) {
        case 'usuarios':
            echo '<td><strong>' . e($registro['nome']) . '</strong><br><small>' . e($registro['detalhe']) . '</small></td>';
            echo '<td>' . e($registro['setor']) . '</td>';
            renderizarStatus($registro['status'], 'Ativo', 'Inativo');
            break;
        case 'setores':
            echo '<td><strong>' . e($registro['nome']) . '</strong></td>';
            renderizarStatus($registro['status'], 'Ativo', 'Inativo');
            break;
        case 'salas':
            echo '<td><strong>' . e($registro['nome']) . '</strong><br><small>Número: ' . e($registro['numero']) . '</small></td>';
            echo '<td>' . e($registro['capacidade']) . '</td>';
            echo '<td>' . e($registro['descricao']) . '</td>';
            echo '<td>' . e($registro['andar']) . '</td>';
            renderizarStatus($registro['status'], 'Ativo', 'Inativo');
            break;
        case 'equipamentos':
            echo '<td><strong>' . e($registro['nome']) . '</strong><br><small>' . e($registro['especificacoes']) . '</small></td>';
            echo '<td>' . e($registro['categoria']) . '</td>';
            renderizarStatus($registro['status'], 'Ativo', 'Inativo');
            break;
    }

    $dadosEdicao = match ($tipo) {
        'usuarios' => [
            'nome' => $registro['nome'],
            'email' => $registro['detalhe'],
            'tel' => $registro['tel'],
            'id_setor' => $registro['id_setor'],
            'adm_permissao' => $registro['adm_permissao'],
            'status' => $registro['status']
        ],
        'setores' => ['nome' => $registro['nome'], 'status' => $registro['status']],
        'salas' => [
            'nome' => $registro['nome'],
            'numero' => $registro['numero'],
            'capacidade' => $registro['capacidade'],
            'andar' => $registro['andar'],
            'descricao' => $registro['descricao'],
            'status' => $registro['status']
        ],
        'equipamentos' => [
            'nome' => $registro['nome'],
            'categoria' => $registro['categoria'],
            'especificacoes' => $registro['especificacoes'],
            'status' => $registro['status']
        ],
    };

    echo "<td class='acoes'>";
    if ($tipo === 'salas') {
        echo "<a class='button action' href='imagens_sala.php?id={$id}' aria-label='Gerenciar imagens da sala' title='Imagens da sala'>";
        echo "<i class='fa-regular fa-images'></i></a> ";
    }
    echo "<button type='button' class='button action edit btn_editar' aria-label='Editar registro' data-id='{$id}' data-tipo='" . e($tipo) . "' data-registro='" . e(json_encode($dadosEdicao, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) . "'>";
    echo "<i class='fa-regular fa-pen-to-square'></i></button> ";
    echo "<a class='button action del' href='" . e($pagina['excluir']) . "?id={$id}' aria-label='Excluir registro' onclick=\"return confirm('Deseja excluir este registro?')\">";
    echo "<i class='fa-regular fa-trash-can'></i></a>";
    echo '</td></tr>';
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
            <div class="gerenciar_titulo">
                <div>
                    <h3><?= e($pagina['titulo']) ?></h3>
                    <p>Registros cadastrados nesta categoria.</p>
                </div>
            </div>

            <form method="get" class="gerenciar_pesquisa">
                <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
                <label class="barra_pesquisa">
                    <button type="submit" class="btn_buscar" aria-label="Pesquisar">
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
                                <?php renderizarLinha($tipo, $registro, $pagina); ?>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= count($pagina['colunas']) ?>" class="sem_registros">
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

    <dialog id="dialog_editar" class="dialog_editar" aria-labelledby="dialog_titulo">
        <form method="post" id="form_editar" class="form_dialog">
            <input type="hidden" name="acao" value="editar">
            <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
            <input type="hidden" name="id" id="editar_id">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <div class="dialog_cabecalho">
                <div>
                    <h2 id="dialog_titulo">Editar registro</h2>
                    <p id="dialog_descricao">Altere os dados abaixo.</p>
                </div>
                <button type="button" class="dialog_fechar" id="fechar_dialog" aria-label="Fechar edição">&times;</button>
            </div>
            <div id="campos_edicao" class="campos_edicao"></div>
            <div class="info_status">
                <h3>Atenção!</h3>
                <p>Ao mudar o status de um elemento, ele pode se tornar indisponível pra ser usado e desativado do sistema</p>
            </div>
            <div class="dialog_acoes">
                <button type="button" class="dialog_cancelar" id="cancelar_edicao">Cancelar</button>
                <button type="submit" class="dialog_salvar"><i class="fa-solid fa-floppy-disk"></i> Salvar alterações</button>
            </div>
        </form>
    </dialog>

    <?php include __DIR__ . "/../../includes/mensagem.php"; ?>
    <?php include __DIR__ . "/../../includes/script.php"; ?>
    <script>
        (() => {
            const dialog = document.getElementById('dialog_editar');
            const form = document.getElementById('form_editar');
            const campos = document.getElementById('campos_edicao');
            const titulo = document.getElementById('dialog_titulo');
            const idInput = document.getElementById('editar_id');
            const tipoInput = form.querySelector('[name="tipo"]');

            const setores = <?= json_encode($setoresAtivos, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
            const esquemas = {
                usuarios: [{
                        name: 'nome',
                        label: 'Nome completo',
                        type: 'text',
                        required: true,
                        max: 100
                    },
                    {
                        name: 'email',
                        label: 'E-mail',
                        type: 'email',
                        required: true,
                        max: 150
                    },
                    {
                        name: 'tel',
                        label: 'Telefone',
                        type: 'tel',
                        required: false,
                        max: 11
                    },
                    {
                        name: 'id_setor',
                        label: 'Setor',
                        type: 'select',
                        required: true,
                        options: setores.map(s => ({
                            value: s.id_setor,
                            label: s.nome_set
                        }))
                    },
                    {
                        name: 'adm_permissao',
                        label: 'Permissão',
                        type: 'select',
                        required: true,
                        options: [{
                            value: 0,
                            label: 'Usuário comum'
                        }, {
                            value: 1,
                            label: 'Administrador'
                        }]
                    },
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        required: true,
                        options: [{
                            value: 1,
                            label: 'Ativo'
                        }, {
                            value: 0,
                            label: 'Inativo'
                        }]
                    }
                ],
                setores: [{
                        name: 'nome',
                        label: 'Nome do setor',
                        type: 'text',
                        required: true,
                        max: 50
                    },
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        required: true,
                        options: [{
                            value: 1,
                            label: 'Ativo'
                        }, {
                            value: 0,
                            label: 'Inativo'
                        }]
                    }
                ],
                salas: [{
                        name: 'nome',
                        label: 'Nome da sala',
                        type: 'text',
                        required: true,
                        max: 100
                    },
                    {
                        name: 'numero',
                        label: 'Número',
                        type: 'number',
                        required: true,
                        max: 20
                    },
                    {
                        name: 'andar',
                        label: 'Andar',
                        type: 'number',
                        required: true,
                        min: 0
                    },
                    {
                        name: 'capacidade',
                        label: 'Capacidade',
                        type: 'number',
                        required: true,
                        min: 0
                    },
                    {
                        name: 'descricao',
                        label: 'Descrição',
                        type: 'textarea',
                        required: false,
                        max: 255
                    },
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        required: true,
                        options: [{
                            value: 1,
                            label: 'Ativo'
                        }, {
                            value: 0,
                            label: 'Inativo'
                        }]
                    }
                ],
                equipamentos: [{
                        name: 'nome',
                        label: 'Nome do equipamento',
                        type: 'text',
                        required: true,
                        max: 50
                    },
                    {
                        name: 'categoria',
                        label: 'Categoria',
                        type: 'text',
                        required: true,
                        max: 50
                    },
                    {
                        name: 'especificacoes',
                        label: 'Especificações',
                        type: 'textarea',
                        required: false,
                        max: 255
                    },
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        required: true,
                        options: [{
                            value: 1,
                            label: 'Ativo'
                        }, {
                            value: 0,
                            label: 'Inativo'
                        }]
                    }
                ]
            };

            function criarCampo(def, valor) {
                const grupo = document.createElement('div');
                grupo.className = 'campo_dialog';
                const label = document.createElement('label');
                label.htmlFor = 'campo_' + def.name;
                label.textContent = def.label;
                grupo.appendChild(label);

                let input;
                if (def.type === 'select') {
                    input = document.createElement('select');
                    (def.options || []).forEach(opcao => {
                        const option = document.createElement('option');
                        option.value = opcao.value;
                        option.textContent = opcao.label;
                        input.appendChild(option);
                    });
                } else if (def.type === 'textarea') {
                    input = document.createElement('textarea');
                    input.rows = 3;
                } else {
                    input = document.createElement('input');
                    input.type = def.type;
                    if (def.max) input.maxLength = def.max;
                    if (def.min !== undefined) input.min = def.min;
                }

                input.id = 'campo_' + def.name;
                input.name = def.name;
                input.required = !!def.required;
                input.value = valor ?? '';
                grupo.appendChild(input);
                return grupo;
            }

            document.querySelectorAll('.btn_editar').forEach(botao => {
                botao.addEventListener('click', () => {
                    let registro;
                    try {
                        registro = JSON.parse(botao.dataset.registro);
                    } catch (erro) {
                        alert('Não foi possível carregar os dados deste registro.');
                        return;
                    }

                    const tipo = botao.dataset.tipo;
                    const definicoes = esquemas[tipo];
                    if (!definicoes) return;

                    campos.replaceChildren();
                    titulo.textContent = 'Editar ' + ({
                        usuarios: 'usuário',
                        setores: 'setor',
                        salas: 'sala',
                        equipamentos: 'equipamento'
                    } [tipo]);
                    idInput.value = botao.dataset.id;
                    tipoInput.value = tipo;

                    definicoes.forEach(def => campos.appendChild(criarCampo(def, registro[def.name])));
                    dialog.showModal();
                });
            });

            function fecharDialog() {
                dialog.close();
            }
            document.getElementById('fechar_dialog').addEventListener('click', fecharDialog);
            document.getElementById('cancelar_edicao').addEventListener('click', fecharDialog);
            dialog.addEventListener('click', evento => {
                if (evento.target === dialog) fecharDialog();
            });
        })();
    </script>
</body>

</html>