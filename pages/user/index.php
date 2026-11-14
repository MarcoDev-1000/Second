<?php
require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";
require_once __DIR__ . "/../../script/imagens_sala.php";


$result_salas = $conn->query("SELECT * FROM salas WHERE status_sala <> 'Inativo'  ORDER BY numero ASC");
$salas = [];
while ($linha = $result_salas->fetch_assoc()) {
    $salas[] = $linha;
}

$result_salas->free();

$andar_sql = "SELECT MAX(andar) as max_andar FROM salas;";
$result_andar = $conn->query($andar_sql);
$andar = $result_andar->fetch_assoc();

$imagens_salas = [];
$result_imgs = $conn->query("SELECT id_sala, caminho FROM sala_imagens ORDER BY id_sala, ordem, id");
if ($result_imgs) {
    while ($img = $result_imgs->fetch_assoc()) {
        $imagens_salas[$img['id_sala']][] = $img['caminho'];
    }
    $result_imgs->free();
}

$equipamentos_salas = [];

$sql_equipamentos = "
    SELECT
        se.id_sala,
        e.nome_equip,
        se.quantidade
    FROM sala_equipamentos se
    INNER JOIN equipamentos e
        ON se.id_equip = e.id_equip
    WHERE e.status_equip <> 0
    ORDER BY e.nome_equip ASC
";

$result_equipamentos = $conn->query($sql_equipamentos);

if ($result_equipamentos) {
    while ($equip = $result_equipamentos->fetch_assoc()) {
        $equipamentos_salas[$equip['id_sala']][] = [
            'nome' => $equip['nome_equip'],
            'quantidade' => $equip['quantidade']
        ];
    }

    $result_equipamentos->free();
}

$result_agendas = $conn->query("SELECT a.id_agenda, a.titulo_agenda, a.status, a.data_ini, a.data_fim, a.descricao, s.nome_sala, s.numero, u.id_usuario, u.nome, u.email FROM agenda a
                                INNER JOIN salas s
                                ON s.id_sala = a.id_sala
                                INNER JOIN usuarios u
                                ON u.id_usuario = a.id_usuario
                                WHERE a.status <> 'Concluido' AND a.status <> 'Cancelado'
                                ORDER BY data_ini ASC");

$hoje = new DateTime("now", new DateTimeZone('America/Sao_Paulo'));
$formatador = new IntlDateFormatter(
    'pt_BR',
    IntlDateFormatter::FULL,
    IntlDateFormatter::NONE,
    'America/Sao_Paulo',
    IntlDateFormatter::GREGORIAN,
    "EEEE, d 'de' MMMM 'de' yyyy"
);

$_SESSION['index'] = 'user';

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_user.php") ?>
    <main>
        <section class="header" aria-labelledby="titulo-dashboard">
            <div class="cumprimento">
                <h2 id="titulo-dashboard">
                    Bem-vindo,
                    <?php echo e($_SESSION['nome'] ?? "Visitante"); ?>!
                </h2>
                <p>Organize seus compromissos e acompanhe seus agendamentos.</p>
                <div class="data">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                    <h3 id="data_atual">
                        <?php echo $formatador->format($hoje); ?>
                    </h3>
                </div>
            </div>
            <div class="box_button">
                <button
                    type="button"
                    onclick="document.getElementById('modal_add_event').showModal()"
                    aria-haspopup="dialog"
                    aria-controls="modal_add_event">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Criar agendamento
                </button>
                <a class="button" href="minha_agenda.php">
                    <i class="fa-regular fa-rectangle-list"></i>
                    Meus agendamentos
                </a>
            </div>
        </section>

        <section id="agendamentos" aria-labelledby="titulo-agendamentos">
            <div>
                <h3 id="titulo-agendamentos">Agendamentos</h3>
                <p>
                    Consulte os compromissos e confira seus horários e salas.
                </p>
                <br>
            </div>

            <div class="agendas">
                <?php if ($result_agendas->num_rows > 0): ?>
                    <?php while ($agenda = $result_agendas->fetch_assoc()): ?>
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
                            data-id-usuario="<?= e($agenda['id_usuario']) ?>"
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
                            data-usuario="<?= e($agenda['nome']) ?>"
                            data-descricao="<?= e($agenda['descricao']) ?>"
                            data-email="<?= e($agenda['email']) ?>">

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
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class='estado-vazio'>
                        <i class='fa-regular fa-calendar-xmark' aria-hidden='true'></i>
                        <h4>Nenhum agendamento encontrado</h4>
                        <br>
                        <p>
                            Você ainda não tem agendamentos para consultar.
                            Que tal criar um novo?
                        </p>
                        <br>
                        <button type='button' onclick="document.getElementById('modal_add_event').showModal()">Criar agendamento</button>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="salas" aria-labelledby="titulo-salas">
            <div>
                <h3 class="titulo" id="titulo-salas">Nossas salas</h3>
                <p>Confira as salas cadastradas antes de fazer seu agendamento.</p>
                <hr>
            </div>
            <div id="andares">
                <?php foreach (range(1, $andar['max_andar']) as $i): ?>

                    <?php
                    $salasDoAndar = array_filter(
                        $salas,
                        fn($sala) => (int) $sala['andar'] === (int) $i
                    );
                    ?>
                    <section
                        class="andar-salas"
                        data-andar="<?= $i ?>"
                        aria-labelledby="titulo-<?= $i ?>-andar">
                        <h4 id="titulo-<?= $i ?>-andar"><?= $i ?>º andar</h4>
                        <div class="salas">
                            <?php if (empty($salasDoAndar)): ?>
                                <p>Nenhuma sala cadastrada neste andar.</p>
                            <?php else: ?>
                                <?php foreach ($salasDoAndar as $sala): ?>
                                    <?php
                                    $imgs = $imagens_salas[$sala['id_sala']] ?? [];
                                    $nomeSala = e($sala['nome_sala']);
                                    $numeroSala = e((string)$sala['numero']);
                                    $totalImgs = count($imgs);
                                    $class_status_sala = statusClassSala($sala['status_sala']);
                                    ?>
                                    <article class="sala">
                                        <div
                                            class="carrossel"
                                            data-carrossel
                                            role="group"
                                            aria-roledescription="carrossel"
                                            aria-label="Imagens de <?= $nomeSala ?>">
                                            <?php if ($totalImgs > 0): ?>
                                                <div class="carrossel_faixa" tabindex="0">
                                                    <?php foreach ($imgs as $indiceImagem => $caminho): ?>
                                                        <?php
                                                        $url = e(img_sala_url($caminho));
                                                        $numeroImagem = $indiceImagem + 1;
                                                        ?>
                                                        <img
                                                            class="carrossel_slide"
                                                            src="<?= $url ?>"
                                                            alt="<?= $nomeSala ?> - imagem <?= $numeroImagem ?> de <?= $totalImgs ?>"
                                                            loading="lazy"
                                                            draggable="false">
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php if ($totalImgs > 1): ?>
                                                    <button
                                                        type="button"
                                                        class="carrossel_btn carrossel_prev"
                                                        aria-label="Imagem anterior">
                                                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        class="carrossel_btn carrossel_next"
                                                        aria-label="Próxima imagem">
                                                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                                    </button>
                                                    <div class="carrossel_pontos">
                                                        <?php for ($indicePonto = 0; $indicePonto < $totalImgs; $indicePonto++): ?>
                                                            <?php $numeroImagem = $indicePonto + 1; ?>
                                                            <button
                                                                type="button"
                                                                class="carrossel_ponto"
                                                                aria-label="Ir para a imagem <?= $numeroImagem ?>"></button>
                                                        <?php endfor; ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <div class="carrossel_vazio">
                                                    <i class="fa-regular fa-image" aria-hidden="true"></i>
                                                    <span>Sem imagens</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <h5><?= $nomeSala ?></h5>
                                        <p>Número: <?= $numeroSala ?></p>
                                        <span class="<?= $class_status_sala ?>"><?= $sala['status_sala'] ?></span>
                                        <?php
                                        $equipamentosSala = $equipamentos_salas[$sala['id_sala']] ?? [];

                                        $dadosEquipamentos = [];

                                        foreach ($equipamentosSala as $equipamento) {
                                            $dadosEquipamentos[] = [
                                                'nome' => $equipamento['nome'],
                                                'quantidade' => (int) $equipamento['quantidade']
                                            ];
                                        }
                                        ?>

                                        <button
                                            type="button"
                                            class="btn_info_sala"
                                            data-nome="<?= $nomeSala ?>"
                                            data-status="<?= $sala['status_sala'] ?>"
                                            data-class-status="<?= $class_status_sala ?>"
                                            data-numero="<?= $numeroSala ?>"
                                            data-andar="<?= (int) $sala['andar'] ?>"
                                            data-capacidade="<?= (int) $sala['capacidade'] ?>"
                                            data-descricao="<?= e($sala['descricao'] ?? '') ?>"
                                            data-equipamentos="<?= e(json_encode($dadosEquipamentos, JSON_UNESCAPED_UNICODE)) ?>">
                                            Ver informações
                                        </button>
                                    </article>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <?php include("../../includes/modais/modal_agenda.php"); ?>
    <?php include("../../includes/modais/modal_info_agenda.php"); ?>
    <?php include("../../includes/modais/modal_info_sala.php"); ?>

    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>

    <?php include("../../script/agendas.php") ?>

    <script src="../../script/carrossel.js?v=<?= time() ?>"></script>
    <script src="../../script/modal_info_sala.js?v=<?= time() ?>"></script>

</body>

</html>