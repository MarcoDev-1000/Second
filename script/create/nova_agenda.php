<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../google_calendar.php";


$id_usuario = intval($_SESSION['id_usuario']);
$sala = intval($_POST['sala'] ?? 0);
$titulo = trim($_POST['titulo'] ?? '');
$data_inicio = trim($_POST['data_inicio'] ?? '');
$hora_inicio = trim($_POST['hora_inicio'] ?? '');
$data_final = trim($_POST['data_final'] ?? '');
$hora_final = trim($_POST['hora_final'] ?? '');
$descricao = trim($_POST['descricao'] ?? 'Sem descrição');

$_SESSION['form'] = [
    'sala' => $sala,
    'titulo' => $titulo,
    'data_inicio' => $data_inicio,
    'hora_inicio' => $hora_inicio,
    'data_final' => $data_final,
    'hora_final' => $hora_final,
    'descricao' => $descricao,
];

function validarData(string $data): bool
{
    $data = trim($data);
    $dataFormatada = DateTime::createFromFormat(
        '!Y-m-d',
        $data
    );
    if (!$dataFormatada) {
        return false;
    }
    $erros = DateTime::getLastErrors();
    if (
        $erros !== false &&
        (
            $erros['warning_count'] > 0 ||
            $erros['error_count'] > 0
        )
    ) {
        return false;
    }
    return $dataFormatada->format('Y-m-d') === $data;
}


function validarHora(string $hora): bool
{
    return preg_match(
        '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
        $hora
    ) === 1;
}

$data = new DateTime($data_inicio);
$diaSemana = (int) $data->format('N');

$sql = "SELECT aberto, hora_abertura, hora_fechamento
        FROM horario_funcionamento
        WHERE dia_semana = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $diaSemana);
$stmt->execute();

$horario = $stmt->get_result()->fetch_assoc();
$stmt->close();

$location = $_SESSION['index'];

if (!$horario || (int) $horario['aberto'] !== 1) {
    header("Location: ../../pages/{$location}/index.php?erro=local_fechado");
    exit;
}

if ($sala <= 0) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=sala"
    );
    exit;
}

if ($titulo === '') {
    header(
        "Location: ../../pages/{$location}/index.php?erro=titulo"
    );
    exit;
}

if (mb_strlen($titulo) > 150) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=titulo_longo"
    );
    exit;
}

if (mb_strlen($descricao) > 1000) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=descricao_longa"
    );
    exit;
}

if (!validarData($data_inicio)) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=data_inicio"
    );
    exit;
}

if (!validarData($data_final)) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=data_final"
    );
    exit;
}

if (!validarHora($hora_inicio)) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=hora_inicio"
    );
    exit;
}
if (!validarHora($hora_final)) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=hora_final"
    );
    exit;
}

try {
    $timezone = new DateTimeZone(
        "America/Sao_Paulo"
    );

    $ini = new DateTime(
        "$data_inicio $hora_inicio",
        $timezone
    );

    $fim = new DateTime(
        "$data_final $hora_final",
        $timezone
    );
} catch (Exception $e) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=data_horario"
    );
    exit;
}

if ($fim <= $ini) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=horario"
    );
    exit;
}

$agora = new DateTime("now", $timezone);
if ($ini < $agora) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=data_passada"
    );
    exit;
}

$duracao = $fim->getTimestamp() - $ini->getTimestamp();
if ($duracao > 86400) {
    header(
        "Location: ../../pages/{$location}/index.php?erro=duracao"
    );
    exit;
}

$dateTime_ini = $ini->format(
    "Y-m-d H:i"
);

$dateTime_fim = $fim->format(
    "Y-m-d H:i"
);

$service = null;

try {
    $service = obterGoogleCalendar(
        $conn,
        $id_usuario
    );
} catch (Throwable $e) {
    // O Google Calendar é opcional.
    $service = null;
}

$conn->begin_transaction();

try {

    $stmt_sala = $conn->prepare(
        "SELECT id_sala, nome_sala, numero
         FROM salas
         WHERE id_sala = ?
         FOR UPDATE"
    );
    if (!$stmt_sala) {
        throw new Exception(
            "Erro ao preparar consulta da sala."
        );
    }
    $stmt_sala->bind_param(
        "i",
        $sala
    );
    $stmt_sala->execute();
    $result = $stmt_sala->get_result();
    $row = $result->fetch_assoc();
    $result->free();
    $stmt_sala->close();

    if (!$row) {
        throw new Exception(
            "Sala não encontrada."
        );
    }
    $nome_sala = $row['nome_sala'];
    $numero_sala = $row['numero'];

    $sql_conflito = "
        SELECT id_agenda
        FROM agenda
        WHERE id_sala = ?
        AND data_ini < ?
        AND data_fim > ?
        LIMIT 1
    ";
    $stmt_conflito = $conn->prepare(
        $sql_conflito
    );
    if (!$stmt_conflito) {
        throw new Exception(
            "Erro ao verificar disponibilidade."
        );
    }
    $stmt_conflito->bind_param(
        "iss",
        $sala,
        $dateTime_fim,
        $dateTime_ini
    );
    $stmt_conflito->execute();
    $resultado_conflito = $stmt_conflito->get_result();
    $conflito = $resultado_conflito->fetch_assoc();
    $resultado_conflito->free();
    $stmt_conflito->close();
    if ($conflito) {

        throw new Exception(
            "Sala ocupada neste horário."
        );
    }

    $sql = "
        INSERT INTO agenda
        (
            id_usuario,
            id_sala,
            titulo_agenda,
            data_ini,
            data_fim,
            descricao
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception(
            "Erro ao preparar agendamento."
        );
    }
    $stmt->bind_param(
        "iissss",
        $id_usuario,
        $sala,
        $titulo,
        $dateTime_ini,
        $dateTime_fim,
        $descricao
    );
    if (!$stmt->execute()) {
        $stmt->close();
        throw new Exception(
            "Não foi possível criar o agendamento."
        );
    }
    $id_agenda = $conn->insert_id;
    $stmt->close();

    if ($service) {
        $id_google_event = null;

        try {
            $localizacao = $nome_sala;

            if (!empty($numero_sala)) {
                $localizacao .= " - Sala " . $numero_sala;
            }

            $evento = new Google\Service\Calendar\Event();
            $evento->setSummary($titulo);
            $evento->setDescription($descricao);
            $evento->setLocation($localizacao);

            $inicio_evento =
                new Google\Service\Calendar\EventDateTime();

            $inicio_evento->setDateTime(
                $ini->format('Y-m-d\TH:i:sP')
            );
            $inicio_evento->setTimeZone('America/Sao_Paulo');
            $evento->setStart($inicio_evento);

            $fim_evento =
                new Google\Service\Calendar\EventDateTime();

            $fim_evento->setDateTime(
                $fim->format('Y-m-d\TH:i:sP')
            );
            $fim_evento->setTimeZone('America/Sao_Paulo');
            $evento->setEnd($fim_evento);

            // Tenta criar o evento no Google.
            $evento_criado = $service->events->insert(
                'primary',
                $evento
            );

            $id_google_event = $evento_criado->getId();

            // Salva o ID somente se o evento foi criado.
            if (!empty($id_google_event)) {
                $stmt_update = $conn->prepare(
                    "UPDATE agenda
                     SET id_google_event = ?
                     WHERE id_agenda = ?"
                );

                if ($stmt_update) {
                    $stmt_update->bind_param(
                        "si",
                        $id_google_event,
                        $id_agenda
                    );

                    if (!$stmt_update->execute()) {
                        // O evento não será vinculado ao agendamento.
                        try {
                            $service->events->delete(
                                'primary',
                                $id_google_event
                            );
                        } catch (Throwable $e) {
                            // Não interrompe o agendamento local.
                        }
                    }

                    $stmt_update->close();
                } else {
                    // Tenta remover o evento órfão do Google.
                    try {
                        $service->events->delete(
                            'primary',
                            $id_google_event
                        );
                    } catch (Throwable $e) {
                        // Não interrompe o agendamento local.
                    }
                }
            }
        } catch (Throwable $e) {
            // Se o Google falhar, mantém o agendamento local.
        }
    }

    $conn->commit();
    unset($_SESSION['form']);
    header("Location: ../../pages/{$location}/index.php?sucesso=agenda_criada");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    $mensagem = $e->getMessage();

    if ($mensagem === "Sala não encontrada.") {
        $erro = "sala";
    } elseif ($mensagem === "Sala ocupada neste horário.") {
        $erro = "sala_ocupada";
    } elseif ($mensagem === "Erro ao criar evento no Google.") {
        $erro = "google_evento";
    } elseif ($mensagem === "Erro ao salvar evento Google.") {
        $erro = "google_evento";
    } elseif ($mensagem === "Erro ao vincular evento Google.") {
        $erro = "google_evento";
    } else {
        $erro = "agendamento";
    }
    header(
        "Location: ../../pages/{$location}/index.php?erro=" . $erro
    );
    exit;
}
