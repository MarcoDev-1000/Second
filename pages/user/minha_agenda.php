<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

function dataValida($data): bool
{
    if (!is_string($data)) {
        return false;
    }

    $objeto = DateTime::createFromFormat('!Y-m-d', $data);

    return $objeto !== false
        && $objeto->format('Y-m-d') === $data;
}

$inicioPadrao = date('Y-m-01');
$fimPadrao = date('Y-m-t');

$inicio = $_GET['inicio'] ?? $inicioPadrao;
$fim = $_GET['fim'] ?? $fimPadrao;

if (!dataValida($inicio) || !dataValida($fim) || $inicio > $fim) {
    $inicio = $inicioPadrao;
    $fim = $fimPadrao;
}

$sql_agendas = "SELECT 
                    a.id_agenda,
                    a.titulo_agenda, 
                    a.status, 
                    a.data_ini, 
                    a.data_fim, 
                    a.descricao, 
                    s.nome_sala, 
                    s.numero 
                FROM agenda a
                INNER JOIN salas s
                    ON s.id_sala = a.id_sala
                WHERE a.id_usuario = ? AND
                      a.data_ini > ? AND
                      a.data_fim < ?
                ORDER BY data_ini ASC";

$stmt_agendas = $conn->prepare($sql_agendas);
$stmt_agendas->bind_param("iss", $_SESSION['id_usuario'], $inicio, $fim);
$stmt_agendas->execute();
$result = $stmt_agendas->get_result();
$agendas = [];
while ($agenda = $result->fetch_assoc()) {
    $agendas[] = $agenda;
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Agendamentos - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleRelatorios.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/pag_minha_agenda.css?v=<?php echo time() ?>">
</head>

<body>
    <?php include("../../includes/header.php"); ?>
    <?php include("../../includes/nav_user.php"); ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Meus agendamentos</h2>
                <p>Consulte seus históricos de agendamentos</p>
            </div>
        </section>
        <section class="relatorios__filtros">
            <h2>Filtros</h2>

            <form method="GET" class="filtros__form">

                <div class="campo">
                    <label for="inicio">Data inicial</label>
                    <input
                        type="date"
                        id="inicio"
                        name="inicio"
                        value="<?= e($inicio) ?>"
                        required>
                </div>

                <div class="campo">
                    <label for="fim">Data final</label>
                    <input
                        type="date"
                        id="fim"
                        name="fim"
                        value="<?= e($fim) ?>"
                        min="<?= e($inicio) ?>"
                        required>
                </div>

                <div class="filtros__acoes">
                    <button type="submit" class="botao">
                        Aplicar filtros
                    </button>

                    <a class="botao botao--secundario"
                        href="minha_agenda.php">
                        Limpar
                    </a>
                </div>

            </form>
        </section>
        <section id="agendamentos">
            <div id="agenda_agendado" class="agendamentos" aria-labelledby="titulo-agenda_agendado">
                <div class="subtitulo">
                    <h3 id="titulo-agenda_agendado">Agendamentos pendentes <i class="fa-regular fa-calendar-check"></i></h3>
                    <p>
                        Consulte aqui os seus agendamentos pendentes.
                    </p>
                    <br>
                </div>
                <div class="agendas">

                    <?php

                    $agenda_por_status = array_filter(
                        $agendas,
                        fn($agenda) => $agenda['status'] === 'Agendado'
                    );
                    ?>

                    <?php if (empty($agenda_por_status)): ?>
                        <div class='estado-vazio'>
                            <i class='fa-regular fa-calendar-xmark' aria-hidden='true'></i>
                            <br>
                            <p>Você não tem nenhum agendamento agendado.</p>
                        </div>
                    <?php else: ?>

                        <?php foreach ($agenda_por_status as $agenda): ?>
                            <?php

                            $dataIni = new DateTime($agenda['data_ini']);
                            $dataFim = new DateTime($agenda['data_fim']);

                            $dataIni_f = $dataIni->format("d/m/Y");
                            $dataFim_f = $dataFim->format("d/m/Y");
                            $horaIni_f = $dataIni->format("H:i");
                            $horaFim_f = $dataFim->format("H:i");

                            $status_info = statusClassAgenda($agenda['status']);
                            $class_status = $status_info['class'];
                            $class_icon_s = $status_info['icon'];

                            ?>
                            <div
                                class='agenda'
                                tabindex='0'
                                role="button"
                                aria-label="Consultar agendamento: <?= e($agenda['titulo_agenda']) ?>"
                                data-id-usuario="<?= e($_SESSION['id_usuario']) ?>"
                                data-id-agenda="<?= e($agenda['id_agenda']) ?>"
                                data-status="<?= e($agenda['status']) ?>"
                                data-class-status="<?= e($class_status) ?>"
                                data-icon-status="<?= e($class_icon_s) ?>"
                                data-titulo="<?= e($agenda['titulo_agenda']) ?>"
                                data-data-fim="<?= e($dataFim_f) ?>"
                                data-hora-fim="<?= e($horaFim_f) ?>"
                                data-sala="<?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>"
                                data-data-ini="<?= e($dataIni_f) ?>"
                                data-hora-ini="<?= e($horaIni_f) ?>"
                                data-usuario="<?= e($_SESSION['nome']) ?>"
                                data-descricao="<?= e($agenda['descricao']) ?>"
                                data-email="<?= e($_SESSION['email']) ?>">
                                <h4>
                                    <?= e($agenda['titulo_agenda']) ?>
                                </h4>
                                <p>
                                    <i class='fa-solid fa-door-open' aria-hidden='true'></i>
                                    <?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>
                                </p>
                                <div class='data'>
                                    <i class='fa-regular fa-calendar' aria-hidden='true'></i>
                                    <p><?= e($dataIni_f) ?> às <?= e($horaIni_f) ?> até <?= e($horaFim_f) ?></p>
                                </div>
                                <span class="<?= e($class_status)  ?>">
                                    <i class="<?= e($class_icon_s) ?>"></i>
                                    <?= e($agenda['status']) ?>
                                </span>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <div id="agenda_em_andamento" class="agendamentos" aria-labelledby="titulo-agenda_em_andamento">
                <div class="subtitulo">
                    <h3 id="titulo-agenda_em_andamento">Agendamentos em andamento <i class="fa-regular fa-clock"></i></h3>
                    <p>
                        Consulte aqui os seus agendamentos em andamento.
                    </p>
                    <br>
                </div>
                <div class="agendas">

                    <?php

                    $agenda_por_status = array_filter(
                        $agendas,
                        fn($agenda) => $agenda['status'] === 'Em andamento'
                    );
                    ?>

                    <?php if (empty($agenda_por_status)): ?>
                        <div class='estado-vazio'>
                            <i class='fa-regular fa-calendar-xmark' aria-hidden='true'></i>
                            <br>
                            <p>Você não tem nenhum agendamento em andamento.</p>
                        </div>
                    <?php else: ?>

                        <?php foreach ($agenda_por_status as $agenda): ?>
                            <?php

                            $dataIni = new DateTime($agenda['data_ini']);
                            $dataFim = new DateTime($agenda['data_fim']);

                            $dataIni_f = $dataIni->format("d/m/Y");
                            $dataFim_f = $dataFim->format("d/m/Y");
                            $horaIni_f = $dataIni->format("H:i");
                            $horaFim_f = $dataFim->format("H:i");

                            $status_info = statusClassAgenda($agenda['status']);
                            $class_status = $status_info['class'];
                            $class_icon_s = $status_info['icon'];

                            ?>
                            <div
                                class='agenda'
                                tabindex='0'
                                role="button"
                                aria-label="Consultar agendamento: <?= e($agenda['titulo_agenda']) ?>"
                                data-id-usuario="<?= e($_SESSION['id_usuario']) ?>"
                                data-id-agenda="<?= e($agenda['id_agenda']) ?>"
                                data-status="<?= e($agenda['status']) ?>"
                                data-class-status="<?= e($class_status) ?>"
                                data-icon-status="<?= e($class_icon_s) ?>"
                                data-titulo="<?= e($agenda['titulo_agenda']) ?>"
                                data-data-fim="<?= e($dataFim_f) ?>"
                                data-hora-fim="<?= e($horaFim_f) ?>"
                                data-sala="<?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>"
                                data-data-ini="<?= e($dataIni_f) ?>"
                                data-hora-ini="<?= e($horaIni_f) ?>"
                                data-usuario="<?= e($_SESSION['nome']) ?>"
                                data-descricao="<?= e($agenda['descricao']) ?>"
                                data-email="<?= e($_SESSION['email']) ?>">
                                <h4>
                                    <?= e($agenda['titulo_agenda']) ?>
                                </h4>
                                <p>
                                    <i class='fa-solid fa-door-open' aria-hidden='true'></i>
                                    <?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>
                                </p>
                                <div class='data'>
                                    <i class='fa-regular fa-calendar' aria-hidden='true'></i>
                                    <p><?= e($dataIni_f) ?> às <?= e($horaIni_f) ?> até <?= e($horaFim_f) ?></p>
                                </div>
                                <span class="<?= e($class_status)  ?>">
                                    <i class="<?= e($class_icon_s) ?>"></i>
                                    <?= e($agenda['status']) ?>
                                </span>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <div id="agenda_concluido" class="agendamentos" aria-labelledby="titulo-agenda_concluido">
                <div class="subtitulo">
                    <h3 id="titulo-agenda_concluido">Agendamentos concluidos <i class="fa-regular fa-circle-check"></i></h3>
                    <p>
                        Consulte aqui os seus agendamentos concluidos.
                    </p>
                    <br>
                </div>
                <div class="agendas">
                    <?php

                    $agenda_por_status = array_filter(
                        $agendas,
                        fn($agenda) => $agenda['status'] === 'Concluido'
                    );
                    ?>

                    <?php if (empty($agenda_por_status)): ?>
                        <div class='estado-vazio'>
                            <i class='fa-regular fa-calendar-xmark' aria-hidden='true'></i>
                            <br>
                            <p>Você não tem nenhum agendamento concluido.</p>
                        </div>
                    <?php else: ?>

                        <?php foreach ($agenda_por_status as $agenda): ?>
                            <?php

                            $dataIni = new DateTime($agenda['data_ini']);
                            $dataFim = new DateTime($agenda['data_fim']);

                            $dataIni_f = $dataIni->format("d/m/Y");
                            $dataFim_f = $dataFim->format("d/m/Y");
                            $horaIni_f = $dataIni->format("H:i");
                            $horaFim_f = $dataFim->format("H:i");

                            $status_info = statusClassAgenda($agenda['status']);
                            $class_status = $status_info['class'];
                            $class_icon_s = $status_info['icon'];

                            ?>
                            <div
                                class='agenda'
                                tabindex='0'
                                role="button"
                                aria-label="Consultar agendamento: <?= e($agenda['titulo_agenda']) ?>"
                                data-id-usuario="<?= e($_SESSION['id_usuario']) ?>"
                                data-id-agenda="<?= e($agenda['id_agenda']) ?>"
                                data-status="<?= e($agenda['status']) ?>"
                                data-class-status="<?= e($class_status) ?>"
                                data-icon-status="<?= e($class_icon_s) ?>"
                                data-titulo="<?= e($agenda['titulo_agenda']) ?>"
                                data-data-fim="<?= e($dataFim_f) ?>"
                                data-hora-fim="<?= e($horaFim_f) ?>"
                                data-sala="<?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>"
                                data-data-ini="<?= e($dataIni_f) ?>"
                                data-hora-ini="<?= e($horaIni_f) ?>"
                                data-usuario="<?= e($_SESSION['nome']) ?>"
                                data-descricao="<?= e($agenda['descricao']) ?>"
                                data-email="<?= e($_SESSION['email']) ?>">
                                <h4>
                                    <?= e($agenda['titulo_agenda']) ?>
                                </h4>
                                <p>
                                    <i class='fa-solid fa-door-open' aria-hidden='true'></i>
                                    <?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>
                                </p>
                                <div class='data'>
                                    <i class='fa-regular fa-calendar' aria-hidden='true'></i>
                                    <p><?= e($dataIni_f) ?> às <?= e($horaIni_f) ?> até <?= e($horaFim_f) ?></p>
                                </div>
                                <span class="<?= e($class_status)  ?>">
                                    <i class="<?= e($class_icon_s) ?>"></i>
                                    <?= e($agenda['status']) ?>
                                </span>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <div id="agenda_cancelado" class="agendamentos" aria-labelledby="titulo-agenda_cancelado">
                <div class="subtitulo">
                    <h3 id="titulo-agenda_cancelado">Agendamentos cancelado <i class="fa-regular fa-circle-xmark"></i></h3>
                    <p>
                        Consulte aqui os seus agendamentos cancelados.
                    </p>
                    <br>
                </div>
                <div class="agendas">

                    <?php

                    $agenda_por_status = array_filter(
                        $agendas,
                        fn($agenda) => $agenda['status'] === 'Cancelado'
                    );
                    ?>

                    <?php if (empty($agenda_por_status)): ?>
                        <div class='estado-vazio'>
                            <i class='fa-regular fa-calendar-xmark' aria-hidden='true'></i>
                            <br>
                            <p>Você não tem nenhum agendamento cancelado.</p>
                        </div>
                    <?php else: ?>

                        <?php foreach ($agenda_por_status as $agenda): ?>
                            <?php

                            $dataIni = new DateTime($agenda['data_ini']);
                            $dataFim = new DateTime($agenda['data_fim']);

                            $dataIni_f = $dataIni->format("d/m/Y");
                            $dataFim_f = $dataFim->format("d/m/Y");
                            $horaIni_f = $dataIni->format("H:i");
                            $horaFim_f = $dataFim->format("H:i");

                            $status_info = statusClassAgenda($agenda['status']);
                            $class_status = $status_info['class'];
                            $class_icon_s = $status_info['icon'];

                            ?>
                            <div
                                class='agenda'
                                tabindex='0'
                                role="button"
                                aria-label="Consultar agendamento: <?= e($agenda['titulo_agenda']) ?>"
                                data-id-usuario="<?= e($_SESSION['id_usuario']) ?>"
                                data-id-agenda="<?= e($agenda['id_agenda']) ?>"
                                data-status="<?= e($agenda['status']) ?>"
                                data-class-status="<?= e($class_status) ?>"
                                data-icon-status="<?= e($class_icon_s) ?>"
                                data-titulo="<?= e($agenda['titulo_agenda']) ?>"
                                data-data-fim="<?= e($dataFim_f) ?>"
                                data-hora-fim="<?= e($horaFim_f) ?>"
                                data-sala="<?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>"
                                data-data-ini="<?= e($dataIni_f) ?>"
                                data-hora-ini="<?= e($horaIni_f) ?>"
                                data-usuario="<?= e($_SESSION['nome']) ?>"
                                data-descricao="<?= e($agenda['descricao']) ?>"
                                data-email="<?= e($_SESSION['email']) ?>">
                                <h4>
                                    <?= e($agenda['titulo_agenda']) ?>
                                </h4>
                                <p>
                                    <i class='fa-solid fa-door-open' aria-hidden='true'></i>
                                    <?= e($agenda['nome_sala']) ?> - <?= e($agenda['numero']) ?>
                                </p>
                                <div class='data'>
                                    <i class='fa-regular fa-calendar' aria-hidden='true'></i>
                                    <p><?= e($dataIni_f) ?> às <?= e($horaIni_f) ?> até <?= e($horaFim_f) ?></p>
                                </div>
                                <span class="<?= e($class_status)  ?>">
                                    <i class="<?= e($class_icon_s) ?>"></i>
                                    <?= e($agenda['status']) ?>
                                </span>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>