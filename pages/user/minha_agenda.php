<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

$status_agenda = [
    1 => 'Agendado',
    2 => 'Em andamento',
    3 => 'Concluido',
    4 => 'Cancelado'
];

$stmt_agendas = $conn->prepare("SELECT a.id_agenda, a.titulo_agenda, a.status, a.data_ini, a.data_fim, a.descricao, s.nome_sala, s.numero FROM agenda a
                                INNER JOIN salas s
                                ON s.id_sala = a.id_sala
                                WHERE a.id_usuario = ?
                                ORDER BY data_ini ASC");
$stmt_agendas->bind_param("i", $_SESSION['id_usuario']);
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
        <section>
            <section id="agenda_agendado">
                <h2 class="status verde">Agendados</h2>
                <?php

                $agenda_por_status = array_filter(
                    $agendas,
                    fn($agenda) => $agenda['status'] === 'Agendado'
                );
                ?>
                <?php if (empty($agenda_por_status)): ?>
                    <p>Você não tem nenhum agendamento pendente no momento</p>
                <?php else: ?>
                    <?php foreach ($agenda_por_status as $agenda): ?>
                        <?php


                        ?>

                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
            <section id="agenda_em_andamento">
                <h2 class="status amarelo">Em andamento</h2>
                <?php

                $agenda_por_status = array_filter(
                    $agendas,
                    fn($agenda) => $agenda['status'] === 'Em andamento'
                );
                ?>
                <?php if (empty($agenda_por_status)): ?>
                    <p>Você não tem nenhum agendamento em andamento no momento</p>
                <?php else: ?>
                    <?php foreach ($agenda_por_status as $agenda): ?>
                        <?php


                        ?>

                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
            <section id="agenda_concluido">
                <h2 class="status cinza">Concluidos</h2>

                <?php

                $agenda_por_status = array_filter(
                    $agendas,
                    fn($agenda) => $agenda['status'] === 'Concluido'
                );
                ?>
                <?php if (empty($agenda_por_status)): ?>
                    <p>Você não tem nenhum agendamento concluido no momento</p>
                <?php else: ?>
                    <?php foreach ($agenda_por_status as $agenda): ?>
                        <?php


                        ?>

                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
            <section id="agenda_cancelado">
                <h2 class="status vermelho">Cancelados</h2>

                <?php

                $agenda_por_status = array_filter(
                    $agendas,
                    fn($agenda) => $agenda['status'] === 'Cancelado'
                );
                ?>

                <?php if (empty($agenda_por_status)): ?>
                    <p>Você não tem nenhum agendamento cancelado no momento</p>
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
            </section>
        </section>
        <?php include("../../includes/mensagem.php") ?>
        <?php include("../../includes/script.php") ?>
    </main>
</body>

</html>