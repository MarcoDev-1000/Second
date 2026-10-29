<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

$idUsuario = $_SESSION['id_usuario'] ?? null;

if (!$idUsuario) {
    http_response_code(403);
    exit("Acesso negado.");
}

$stmtPermissao = $conn->prepare(
    "SELECT adm_permissao FROM usuarios WHERE id_usuario = ? LIMIT 1"
);
$stmtPermissao->bind_param("i", $idUsuario);
$stmtPermissao->execute();
$usuarioAtual = $stmtPermissao->get_result()->fetch_assoc();
$stmtPermissao->close();

if (!$usuarioAtual || (int) $usuarioAtual['adm_permissao'] !== 1) {
    http_response_code(403);
    exit("Acesso restrito aos administradores.");
}

/*
 * Executa consultas preparadas com parâmetros dinâmicos.
 */
function executarConsulta(mysqli $conn, string $sql, array $params = []): mysqli_stmt
{
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new RuntimeException("Não foi possível preparar a consulta.");
    }

    if ($params) {
        $tipos = str_repeat("s", count($params));
        $referencias = [$tipos];

        foreach ($params as $i => &$valor) {
            $referencias[] = &$valor;
        }
        unset($valor);

        call_user_func_array(
            [$stmt, "bind_param"],
            $referencias
        );
    }

    $stmt->execute();

    return $stmt;
}

/*
 * Escapa os valores exibidos no HTML.
 */
function h($valor): string
{
    return htmlspecialchars(
        (string) ($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$inicioPadrao = date('Y-m-01');
$fimPadrao = date('Y-m-t');

$inicio = $_GET['inicio'] ?? $inicioPadrao;
$fim = $_GET['fim'] ?? $fimPadrao;

/*
 * Valida datas no formato YYYY-MM-DD.
 */
function dataValida($data): bool
{
    if (!is_string($data)) {
        return false;
    }

    $objeto = DateTime::createFromFormat('!Y-m-d', $data);

    return $objeto !== false
        && $objeto->format('Y-m-d') === $data;
}

if (!dataValida($inicio) || !dataValida($fim) || $inicio > $fim) {
    $inicio = $inicioPadrao;
    $fim = $fimPadrao;
}

$salaFiltro = filter_var(
    $_GET['sala'] ?? '',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$responsavelFiltro = filter_var(
    $_GET['responsavel'] ?? '',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$salaFiltro = $salaFiltro === false ? '' : $salaFiltro;
$responsavelFiltro = $responsavelFiltro === false
    ? ''
    : $responsavelFiltro;

$statusPermitidos = [
    'Agendado',
    'Em andamento',
    'Concluido',
    'Cancelado'
];

$statusFiltro = $_GET['status'] ?? '';

if (
    !is_string($statusFiltro)
    || !in_array($statusFiltro, $statusPermitidos, true)
) {
    $statusFiltro = '';
}

/*
 * O fim é exclusivo para que o último dia inteiro seja incluído.
 */
$inicioSql = $inicio . ' 00:00:00';

$fimExclusivo = (new DateTime($fim))
    ->modify('+1 day')
    ->format('Y-m-d') . ' 00:00:00';

/*
 * Filtros reutilizados nas consultas.
 */
$filtrosSql = '';
$paramsFiltros = [];

if ($salaFiltro !== '') {
    $filtrosSql .= ' AND a.id_sala = ?';
    $paramsFiltros[] = (string) $salaFiltro;
}

if ($responsavelFiltro !== '') {
    $filtrosSql .= ' AND a.id_usuario = ?';
    $paramsFiltros[] = (string) $responsavelFiltro;
}

if ($statusFiltro !== '') {
    $filtrosSql .= ' AND a.status = ?';
    $paramsFiltros[] = $statusFiltro;
}

/*
 * Histórico detalhado.
 * São exibidos os agendamentos que se sobrepõem ao período.
 */
$sqlHistorico = "
    SELECT
        a.id_agenda,
        a.titulo_agenda,
        s.nome_sala,
        s.numero,
        u.nome AS responsavel,
        a.data_ini,
        a.data_fim,
        TIMESTAMPDIFF(
            MINUTE,
            a.data_ini,
            a.data_fim
        ) AS duracao_minutos,
        a.status
    FROM agenda a
    INNER JOIN salas s
        ON s.id_sala = a.id_sala
    INNER JOIN usuarios u
        ON u.id_usuario = a.id_usuario
    WHERE a.data_ini < ?
      AND a.data_fim > ?
      $filtrosSql
    ORDER BY a.data_ini DESC
";

$paramsHistorico = array_merge(
    [$fimExclusivo, $inicioSql],
    $paramsFiltros
);

/*
 * Exportação CSV.
 * O mesmo filtro aplicado na tela é aplicado ao arquivo.
 */
if (($_GET['exportar'] ?? '') === 'csv') {
    $stmt = executarConsulta(
        $conn,
        $sqlHistorico,
        $paramsHistorico
    );

    $resultado = $stmt->get_result();

    header('Content-Type: text/csv; charset=UTF-8');
    header(
        'Content-Disposition: attachment; filename="relatorio_salas.csv"'
    );
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $saida = fopen('php://output', 'w');

    // BOM para facilitar a abertura no Excel com acentos.
    fwrite($saida, "\xEF\xBB\xBF");

    fputcsv($saida, [
        'ID',
        'Evento',
        'Sala',
        'Responsável',
        'Início',
        'Fim',
        'Duração (minutos)',
        'Status'
    ], ';', '"', '\\');

    while ($linha = $resultado->fetch_assoc()) {
        $valores = [
            $linha['id_agenda'],
            $linha['titulo_agenda'],
            $linha['nome_sala'],
            $linha['responsavel'],
            $linha['data_ini'],
            $linha['data_fim'],
            $linha['duracao_minutos'],
            $linha['status']
        ];

        /*
         * Evita que textos exportados sejam interpretados
         * como fórmulas por programas de planilha.
         */
        foreach ($valores as &$valor) {
            if (
                is_string($valor)
                && preg_match('/^[\s\x00-\x1F]*[=+\-@]/u', $valor)
            ) {
                $valor = "'" . $valor;
            }
        }
        unset($valor);

        fputcsv($saida, $valores, ';', '"', '\\');
    }

    fclose($saida);
    $stmt->close();
    exit;
}

$sqlSalas = "
    SELECT
        s.id_sala,
        s.nome_sala,
        s.numero,
        COUNT(a.id_agenda) AS total_agendamentos,
        COALESCE(
            SUM(
                GREATEST(
                    0,
                    TIMESTAMPDIFF(
                        MINUTE,
                        GREATEST(a.data_ini, ?),
                        LEAST(a.data_fim, ?)
                    )
                )
            ),
            0
        ) AS total_minutos
    FROM salas s
    LEFT JOIN agenda a
        ON a.id_sala = s.id_sala
        AND a.status <> 'Cancelado'
        AND a.data_ini < ?
        AND a.data_fim > ?
        $filtrosSql
    GROUP BY s.id_sala, s.nome_sala
    ORDER BY total_minutos DESC, s.nome_sala ASC
";

$paramsSalas = array_merge(
    [
        $inicioSql,
        $fimExclusivo,
        $fimExclusivo,
        $inicioSql
    ],
    $paramsFiltros
);

$stmtSalas = executarConsulta($conn, $sqlSalas, $paramsSalas);
$resultadoSalas = $stmtSalas->get_result();

$salasRelatorio = [];
$totalAgendamentos = 0;
$totalMinutos = 0;

while ($linha = $resultadoSalas->fetch_assoc()) {
    $salasRelatorio[] = $linha;
    $totalAgendamentos += (int) $linha['total_agendamentos'];
    $totalMinutos += (int) $linha['total_minutos'];
}

$stmtSalas->close();
$resultadoOpcoesSalas = $conn->query("SELECT id_sala, nome_sala, numero FROM salas ORDER BY nome_sala");

$opcoesSalas = $resultadoOpcoesSalas->fetch_all(MYSQLI_ASSOC);
$resultadoUsuarios = $conn->query(
    "SELECT id_usuario, nome FROM usuarios ORDER BY nome"
);

$opcoesUsuarios = $resultadoUsuarios->fetch_all(MYSQLI_ASSOC);
$stmtHistorico = executarConsulta(
    $conn,
    $sqlHistorico,
    $paramsHistorico
);

$resultadoHistorico = $stmtHistorico->get_result();
$historico = $resultadoHistorico->fetch_all(MYSQLI_ASSOC);

$stmtHistorico->close();
$totalHoras = intdiv($totalMinutos, 60);
$minutosRestantes = $totalMinutos % 60;
$filtrosExportacao = [
    'inicio' => $inicio,
    'fim' => $fim,
    'sala' => $salaFiltro,
    'responsavel' => $responsavelFiltro,
    'status' => $statusFiltro,
    'exportar' => 'csv'
];

$urlExportacao = '?' . http_build_query($filtrosExportacao);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Firjan</title>
    <?php include __DIR__ . "/../../includes/style.php"; ?>
    <link rel="stylesheet" href="../../css/styleRelatorios.css?v=<?php echo filemtime(__DIR__ . '/../../css/styleRelatorios.css'); ?>">
</head>

<body>

    <?php include __DIR__ . "/../../includes/header.php"; ?>
    <?php include __DIR__ . "/../../includes/nav_adm.php"; ?>

    <main>

        <section class="header">
            <div class="cumprimento">
                <h2>Relatórios de uso das salas</h2>
                <p>
                    Consulte os agendamentos e o tempo reservado
                    para cada sala.
                </p>
            </div>

            <a class="botao botao--exportar"
                href="<?php echo h($urlExportacao); ?>">
                Exportar CSV
            </a>
        </section>

        <section class="relatorios__filtros">
            <h2>Filtros do relatório</h2>

            <form method="GET" class="filtros__form">

                <div class="campo">
                    <label for="inicio">Data inicial</label>
                    <input
                        type="date"
                        id="inicio"
                        name="inicio"
                        value="<?php echo h($inicio); ?>"
                        required>
                </div>

                <div class="campo">
                    <label for="fim">Data final</label>
                    <input
                        type="date"
                        id="fim"
                        name="fim"
                        value="<?php echo h($fim); ?>"
                        min="<?php echo h($inicio); ?>"
                        required>
                </div>

                <div class="campo">
                    <label for="sala">Sala</label>
                    <select id="sala" name="sala">
                        <option value="">Todas as salas</option>

                        <?php foreach ($opcoesSalas as $sala): ?>
                            <option
                                value="<?php echo (int) $sala['id_sala']; ?>"
                                <?php echo (string) $salaFiltro === (string) $sala['id_sala'] ? 'selected' : ''; ?>>
                                <?php echo h($sala['nome_sala']) . " - " . h($sala['numero']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="responsavel">Responsável</label>
                    <select id="responsavel" name="responsavel">
                        <option value="">Todos os responsáveis</option>

                        <?php foreach ($opcoesUsuarios as $usuario): ?>
                            <option
                                value="<?php echo (int) $usuario['id_usuario']; ?>"
                                <?php echo (string) $responsavelFiltro === (string) $usuario['id_usuario'] ? 'selected' : ''; ?>>
                                <?php echo h($usuario['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">Todos os status</option>

                        <?php foreach ($statusPermitidos as $status): ?>
                            <option
                                value="<?php echo h($status); ?>"
                                <?php echo $statusFiltro === $status ? 'selected' : ''; ?>>
                                <?php echo h($status); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filtros__acoes">
                    <button type="submit" class="botao">
                        Aplicar filtros
                    </button>

                    <a class="botao botao--secundario"
                        href="relatorios.php">
                        Limpar
                    </a>
                </div>

            </form>
        </section>

        <section class="relatorios__indicadores">
            <article class="indicador">
                <span class="indicador__rotulo">Agendamentos ativos</span>
                <strong><?php echo number_format($totalAgendamentos, 0, ',', '.'); ?></strong>
                <span class="indicador__detalhe">
                    Excluindo cancelamentos
                </span>
            </article>

            <article class="indicador">
                <span class="indicador__rotulo">Horas reservadas</span>
                <strong>
                    <?php echo number_format($totalHoras, 0, ',', '.'); ?>h
                    <?php echo str_pad((string) $minutosRestantes, 2, '0', STR_PAD_LEFT); ?>min
                </strong>
                <span class="indicador__detalhe">
                    Dentro do período selecionado
                </span>
            </article>

            <article class="indicador">
                <span class="indicador__rotulo">Salas cadastradas</span>
                <strong><?php echo count($salasRelatorio); ?></strong>
                <span class="indicador__detalhe">
                    Inclui salas sem utilização
                </span>
            </article>
        </section>

        <section class="relatorios__secao">
            <h2>Horas reservadas por sala</h2>
            <p class="secao__descricao">
                Comparação das horas reservadas no período selecionado.
            </p>

            <div class="grafico__container">
                <canvas id="graficoSalas"
                    role="img"
                    aria-label="Gráfico de horas reservadas por sala">
                    Gráfico de horas reservadas por sala.
                </canvas>
            </div>
        </section>

        <section class="relatorios__secao">
            <h2>Utilização por sala</h2>
            <p class="secao__descricao">
                Comparativo do tempo reservado e da quantidade
                de agendamentos não cancelados.
            </p>

            <div class="tabela__container">
                <table>
                    <thead>
                        <tr>
                            <th>Sala</th>
                            <th>Agendamentos</th>
                            <th>Horas reservadas</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!$salasRelatorio): ?>
                            <tr>
                                <td colspan="3">
                                    Nenhuma sala encontrada.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($salasRelatorio as $sala): ?>
                                <?php
                                $minutosSala = (int) $sala['total_minutos'];
                                $horasSala = intdiv($minutosSala, 60);
                                $minutosSalaRestantes = $minutosSala % 60;
                                ?>

                                <tr>
                                    <td><?php echo h($sala['nome_sala']) . " - " . h($sala['numero']); ?></td>
                                    <td>
                                        <?php echo (int) $sala['total_agendamentos']; ?>
                                    </td>
                                    <td>
                                        <?php echo $horasSala; ?>h
                                        <?php echo str_pad((string) $minutosSalaRestantes, 2, '0', STR_PAD_LEFT); ?>min
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="relatorios__secao">
            <h2>Histórico de agendamentos</h2>
            <p class="secao__descricao">
                <?php echo count($historico); ?> registro(s) encontrado(s)
                com os filtros atuais.
            </p>

            <div class="tabela__container">
                <table>
                    <thead>
                        <tr>
                            <th>Evento</th>
                            <th>Sala</th>
                            <th>Responsável</th>
                            <th>Início</th>
                            <th>Fim</th>
                            <th>Duração</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!$historico): ?>
                            <tr>
                                <td colspan="7">
                                    Nenhum agendamento encontrado para
                                    os filtros selecionados.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($historico as $evento): ?>
                                <?php
                                $duracao = max(
                                    0,
                                    (int) $evento['duracao_minutos']
                                );

                                $horasEvento = intdiv($duracao, 60);
                                $minutosEvento = $duracao % 60;

                                if ($evento['status'] == "Em andamento") {
                                    $clss_status = 'amarelo';
                                } elseif ($evento['status'] == "Agendado") {
                                    $clss_status = 'verde';
                                } elseif ($evento['status'] == "Cancelado") {
                                    $clss_status = 'vermelho';
                                } elseif ($evento['status'] == "Concluido") {
                                    $clss_status = 'cinza';
                                } else {
                                    $clss_status = '';
                                }

                                ?>

                                <tr>
                                    <td><?php echo h($evento['titulo_agenda']); ?></td>
                                    <td><?php echo h($evento['nome_sala']) . " - " . h($evento['numero']); ?></td>
                                    <td><?php echo h($evento['responsavel']); ?></td>
                                    <td>
                                        <?php echo date('d/m/Y H:i', strtotime($evento['data_ini'])); ?>
                                    </td>
                                    <td>
                                        <?php echo date('d/m/Y H:i', strtotime($evento['data_fim'])); ?>
                                    </td>
                                    <td>
                                        <?php echo $horasEvento; ?>h
                                        <?php echo str_pad((string) $minutosEvento, 2, '0', STR_PAD_LEFT); ?>min
                                    </td>
                                    <td>
                                        <span class="status <?= $clss_status ?>">
                                            <?php echo h($evento['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const salas = <?= json_encode(
                            array_map(
                                fn($sala) => $sala['nome_sala'] . ' - ' . $sala['numero'],
                                $salasRelatorio
                            ),
                            JSON_HEX_TAG | JSON_HEX_APOS |
                                JSON_HEX_QUOT | JSON_HEX_AMP
                        ) ?>;

        const minutos = <?= json_encode(
                            array_map(
                                'intval',
                                array_column($salasRelatorio, 'total_minutos')
                            )
                        ) ?>;

        const horas = minutos.map(minutos => minutos / 60);

        const contexto = document
            .getElementById('graficoSalas')
            .getContext('2d');

        new Chart(contexto, {
            type: 'bar',

            data: {
                labels: salas,

                datasets: [{
                    label: 'Horas reservadas',
                    data: horas,
                    backgroundColor: '#08045c',
                    borderRadius: 6,
                    maxBarThickness: 48
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: contexto =>
                                `${contexto.parsed.y.toLocaleString(
                                'pt-BR',
                                { maximumFractionDigits: 2 }
                            )} horas`
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        title: {
                            display: true,
                            text: 'Horas reservadas'
                        }
                    },

                    x: {
                        title: {
                            display: true,
                            text: 'Salas'
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
