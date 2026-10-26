<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

$diasSemana = [
    1 => "Segunda-feira",
    2 => "Terça-feira",
    3 => "Quarta-feira",
    4 => "Quinta-feira",
    5 => "Sexta-feira",
    6 => "Sábado",
    7 => "Domingo"
];

$mensagem = "";
$tipoMensagem = "";

if (empty($_SESSION['csrf_funcionamento'])) {
    $_SESSION['csrf_funcionamento'] = bin2hex(random_bytes(32));
}

try {
    $stmt = $conn->prepare(
        "INSERT IGNORE INTO horario_funcionamento
            (dia_semana, aberto, hora_abertura, hora_fechamento)
         VALUES (?, 0, NULL, NULL)"
    );

    foreach ($diasSemana as $numeroDia => $nomeDia) {
        $stmt->bind_param("i", $numeroDia);
        $stmt->execute();
    }

    $stmt->close();
} catch (Throwable $e) {
    error_log("Erro ao inicializar funcionamento: " . $e->getMessage());
    http_response_code(500);
    exit("Não foi possível carregar as configurações de funcionamento.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenRecebido = $_POST['csrf_token'] ?? '';
    $tokenSessao = $_SESSION['csrf_funcionamento'] ?? '';

    if (
        !is_string($tokenRecebido) ||
        !is_string($tokenSessao) ||
        !hash_equals($tokenSessao, $tokenRecebido)
    ) {
        $mensagem = "Sua sessão de segurança expirou. Atualize a página e tente novamente.";
        $tipoMensagem = "erro";
    } else {
        $configuracoes = $_POST['dias'] ?? null;
        $dadosValidados = [];
        $erroValidacao = "";

        if (!is_array($configuracoes)) {
            $erroValidacao = "Os dados enviados são inválidos.";
        } else {
            foreach ($diasSemana as $numeroDia => $nomeDia) {
                $dadosDia = $configuracoes[$numeroDia] ?? null;

                if (!is_array($dadosDia)) {
                    $erroValidacao = "Dados inválidos para {$nomeDia}.";
                    break;
                }

                $aberto = isset($dadosDia['aberto']) &&
                    $dadosDia['aberto'] === '1';

                if (!$aberto) {
                    $dadosValidados[$numeroDia] = [
                        'aberto' => 0,
                        'abertura' => null,
                        'fechamento' => null
                    ];
                    continue;
                }

                $abertura = $dadosDia['abertura'] ?? '';
                $fechamento = $dadosDia['fechamento'] ?? '';

                $formatoHora = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';

                if (
                    !is_string($abertura) ||
                    !is_string($fechamento) ||
                    !preg_match($formatoHora, $abertura) ||
                    !preg_match($formatoHora, $fechamento)
                ) {
                    $erroValidacao = "Informe horários válidos para {$nomeDia}.";
                    break;
                }

                if ($abertura >= $fechamento) {
                    $erroValidacao =
                        "Em {$nomeDia}, o fechamento deve ser posterior à abertura.";
                    break;
                }

                $dadosValidados[$numeroDia] = [
                    'aberto' => 1,
                    'abertura' => $abertura . ':00',
                    'fechamento' => $fechamento . ':00'
                ];
            }
        }

        if ($erroValidacao !== "") {
            $mensagem = $erroValidacao;
            $tipoMensagem = "erro";
        } else {
            try {
                $conn->begin_transaction();

                $sql = "INSERT INTO horario_funcionamento
                            (dia_semana, aberto, hora_abertura, hora_fechamento)
                        VALUES (?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE
                            aberto = VALUES(aberto),
                            hora_abertura = VALUES(hora_abertura),
                            hora_fechamento = VALUES(hora_fechamento)";

                $stmt = $conn->prepare($sql);

                foreach ($dadosValidados as $numeroDia => $dadosDia) {
                    $dia = (int) $numeroDia;
                    $aberto = $dadosDia['aberto'];
                    $abertura = $dadosDia['abertura'];
                    $fechamento = $dadosDia['fechamento'];

                    $stmt->bind_param(
                        "iiss",
                        $dia,
                        $aberto,
                        $abertura,
                        $fechamento
                    );

                    $stmt->execute();
                }

                $stmt->close();
                $conn->commit();

                $mensagem = "Horários de funcionamento salvos com sucesso.";
                $tipoMensagem = "sucesso";

                $_SESSION['csrf_funcionamento'] =
                    bin2hex(random_bytes(32));
            } catch (Throwable $e) {
                $conn->rollback();

                error_log(
                    "Erro ao salvar funcionamento: " . $e->getMessage()
                );

                $mensagem = "Não foi possível salvar as configurações.";
                $tipoMensagem = "erro";
            }
        }
    }
}

$resultado = $conn->query(
    "SELECT dia_semana, aberto, hora_abertura, hora_fechamento
     FROM horario_funcionamento
     ORDER BY dia_semana"
);

$horarios = [];

while ($linha = $resultado->fetch_assoc()) {
    $horarios[(int) $linha['dia_semana']] = $linha;
}

$resultado->free();

function escapar($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Funcionamento da escola</title>
    <?php include("../../includes/style.php"); ?>
    <link rel="stylesheet" href="../../css/pag_styleconfig.css">
    <link rel="stylesheet" href="../../css/pag_horafunc.css?v=<?= time() ?>">
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2 id="titulo-funcionamento">Funcionamento da escola</h2>
                <p>
                    Defina os dias e horários em que os usuários poderão
                    agendar as salas.
                </p>
            </div>
        </section>
        <section aria-labelledby="titulo-funcionamento">
            <?php if ($mensagem !== ""): ?>
                <p role="status">
                    <?= escapar($mensagem) ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapar($_SESSION['csrf_funcionamento']) ?>">

                <fieldset>
                    <legend>Dias e horários</legend>

                    <?php foreach ($diasSemana as $numeroDia => $nomeDia): ?>
                        <?php
                        $horario = $horarios[$numeroDia] ?? [];

                        $aberto = (int) ($horario['aberto'] ?? 0) === 1;

                        $abertura = !empty($horario['hora_abertura'])
                            ? substr($horario['hora_abertura'], 0, 5)
                            : '07:00';

                        $fechamento = !empty($horario['hora_fechamento'])
                            ? substr($horario['hora_fechamento'], 0, 5)
                            : '22:00';
                        ?>

                        <article class="dia-funcionamento">

                            <h2><?= escapar($nomeDia) ?></h2>

                            <label>
                                <input type="hidden" name="dias[<?= $numeroDia ?>][aberto]" value="0">

                                <input
                                    type="checkbox"
                                    name="dias[<?= $numeroDia ?>][aberto]"
                                    value="1"
                                    <?= $aberto ? 'checked' : '' ?>>

                                Escola aberta neste dia
                            </label>

                            <div class="horarios-dia">

                                <div>
                                    <label for="abertura-<?= $numeroDia ?>">
                                        Horário de abertura
                                    </label>

                                    <input
                                        type="time"
                                        id="abertura-<?= $numeroDia ?>"
                                        name="dias[<?= $numeroDia ?>][abertura]"
                                        value="<?= escapar($abertura) ?>"
                                        <?= $aberto ? 'required' : 'disabled' ?>>
                                </div>

                                <div>
                                    <label for="fechamento-<?= $numeroDia ?>">
                                        Horário de fechamento
                                    </label>

                                    <input
                                        type="time"
                                        id="fechamento-<?= $numeroDia ?>"
                                        name="dias[<?= $numeroDia ?>][fechamento]"
                                        value="<?= escapar($fechamento) ?>"
                                        <?= $aberto ? 'required' : 'disabled' ?>>
                                </div>

                            </div>

                            <hr>

                        </article>
                    <?php endforeach; ?>

                </fieldset>

                <p>
                    Os dias desmarcados serão considerados fechados.
                    O horário de fechamento deve ser posterior ao de abertura.
                </p>

                <button type="submit">
                    Salvar configurações
                </button>

            </form>

        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <script>
        document.querySelectorAll('.dia-funcionamento').forEach(function(dia) {
            const checkbox = dia.querySelector('input[type="checkbox"]');
            const horarios = dia.querySelectorAll('input[type="time"]');

            function atualizarHorarios() {
                horarios.forEach(function(campo) {
                    campo.disabled = !checkbox.checked;
                    campo.required = checkbox.checked;
                });
            }

            checkbox.addEventListener('change', atualizarHorarios);
            atualizarHorarios();
        });
    </script>

</body>

</html>