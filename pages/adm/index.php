<?php


require_once __DIR__ . "/../../script/verifica_adm.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/imagens_sala.php";

$total_set = $conn->query("SELECT COUNT(*) AS total_setores FROM setores")->fetch_assoc();
$total_set_at = $conn->query("SELECT COUNT(*) AS total_setores_ativos FROM setores WHERE status_set = 1")->fetch_assoc();
$total_set_ina = $conn->query("SELECT COUNT(*) AS total_setores_inativos FROM setores WHERE status_set = 0")->fetch_assoc();

$total_usu = $conn->query("SELECT COUNT(*) AS total_usuarios FROM usuarios")->fetch_assoc();
$total_usu_at = $conn->query("SELECT COUNT(*) AS total_usuarios_ativos FROM usuarios WHERE status = 1")->fetch_assoc();
$total_usu_ina = $conn->query("SELECT COUNT(*) AS total_usuarios_inativos FROM usuarios WHERE status = 0")->fetch_assoc();

$total_sala = $conn->query("SELECT COUNT(*) AS total_salas FROM salas")->fetch_assoc();
$total_sala_at = $conn->query("SELECT COUNT(*) AS total_salas_ativas FROM salas WHERE status_sala = 1")->fetch_assoc();
$total_sala_ina = $conn->query("SELECT COUNT(*) AS total_salas_inativas FROM salas WHERE status_sala = 0")->fetch_assoc();

$total_equip = $conn->query("SELECT COUNT(*) AS total_equipamentos FROM equipamentos")->fetch_assoc();
$total_equip_at = $conn->query("SELECT COUNT(*) AS total_equipamentos_ativas FROM equipamentos WHERE status_equip = 1")->fetch_assoc();
$total_equip_ina = $conn->query("SELECT COUNT(*) AS total_equipamentos_inativas FROM equipamentos WHERE status_equip = 0")->fetch_assoc();

$result_salas = $conn->query("SELECT * FROM salas WHERE status_sala <> 0  ORDER BY numero ASC");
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

$_SESSION['index'] = "adm";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/pag_indexadm.css?v=<?php echo time() ?>">
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8'); ?>!</h2>
                <p>
                    Gerencie os cadastros
                    e consulte os agendamentos das salas em um só lugar.
                </p>
            </div>
            <button
                type="button"
                onclick="document.getElementById('modal_add_event').showModal()"
                aria-haspopup="dialog"
                aria-controls="modal_add_event">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Criar agendamento
            </button>
        </section>
        <section aria-labelledby="titulo_cadastros">
            <div>
                <h3 id="titulo_cadastros">Gerenciamento de cadastros</h3>
                <p>Cadastre usuários, setores, salas e equipamentos,
                    e acompanhe os registros e seus respectivos status
                    em um só lugar.
                </p>
                <br>
            </div>
            <div class="cards_cad">
                <div class="card_cad">
                    <div class="titulo_cad">
                        <h3>Novo</h3>
                        <h3>setor</h3>
                        <br>
                        <a class="button btn_cad" href="cad_setor.php">+</a>
                    </div>
                    <br>
                    <div class="infos_cad">
                        <a href="registros.php?tipo=setores">
                            <div class="info_cad">
                                <p>Total de setores:</p>
                                <span><?php echo $total_set['total_setores'] ?></span>
                            </div>
                        </a>
                        <div class="info_cad">
                            <p>Setores ativos:</p>
                            <span><?php echo $total_set_at['total_setores_ativos'] ?></span>
                        </div>
                        <div class="info_cad">
                            <p>Setores inativos:</p>
                            <span><?php echo $total_set_ina['total_setores_inativos'] ?></span>
                        </div>
                    </div>
                </div>

                <div class="card_cad">
                    <div class="titulo_cad">
                        <h3>Novo</h3>
                        <h3>usuário</h3>
                        <br>
                        <a class="button btn_cad" href="cad_usuario.php">+</a>
                    </div>
                    <br>
                    <div class="infos_cad">
                        <a href="registros.php?tipo=usuarios">
                            <div class="info_cad">
                                <p>Total de usuários:</p>
                                <span><?php echo $total_usu['total_usuarios'] ?></span>
                            </div>
                        </a>
                        <div class="info_cad">
                            <p>Usuários ativos:</p>
                            <span><?php echo $total_usu_at['total_usuarios_ativos'] ?></span>
                        </div>
                        <div class="info_cad">
                            <p>Usuários inativos:</p>
                            <span><?php echo $total_usu_ina['total_usuarios_inativos'] ?></span>
                        </div>
                    </div>
                </div>

                <div class="card_cad">
                    <div class="titulo_cad">
                        <h3>Nova</h3>
                        <h3>sala</h3>
                        <br>
                        <a class="button btn_cad" href="cad_sala.php">+</a>
                    </div>
                    <br>
                    <div class="infos_cad">
                        <a href="registros.php?tipo=salas">
                            <div class="info_cad">
                                <p>Total de salas:</p>
                                <span><?php echo $total_sala['total_salas'] ?></span>
                            </div>
                        </a>
                        <div class="info_cad">
                            <p>Salas ativas:</p>
                            <span><?php echo $total_sala_at['total_salas_ativas'] ?></span>
                        </div>
                        <div class="info_cad">
                            <p>Salas inativas:</p>
                            <span><?php echo $total_sala_ina['total_salas_inativas'] ?></span>
                        </div>
                    </div>
                </div>

                <div class="card_cad">
                    <div class="titulo_cad">
                        <h3>Novo</h3>
                        <h3>equipamento</h3>
                        <br>
                        <a class="button btn_cad" href="cad_equip.php">+</a>
                    </div>
                    <br>
                    <div class="infos_cad">
                        <a href="registros.php?tipo=equipamentos">
                            <div class="info_cad">
                                <p>Total de equipamentos:</p>
                                <span><?php echo $total_equip['total_equipamentos'] ?></span>
                            </div>
                        </a>
                        <div class="info_cad">
                            <p>Equipamentos ativos:</p>
                            <span><?php echo $total_equip_at['total_equipamentos_ativas'] ?></span>
                        </div>
                        <div class="info_cad">
                            <p>Equipamentos inativos:</p>
                            <span><?php echo $total_equip_ina['total_equipamentos_inativas'] ?></span>
                        </div>
                    </div>
                </div>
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
                <?php
                if ($result_agendas->num_rows > 0) {

                    while ($agenda = $result_agendas->fetch_assoc()) {

                        $dataIni = new DateTime($agenda['data_ini']);
                        $dataFim = new DateTime($agenda['data_fim']);

                        $dataIni_f = $dataIni->format("d/m/Y");
                        $dataFim_f = $dataFim->format("d/m/Y");
                        $horaIni_f = $dataIni->format("H:i");
                        $horaFim_f = $dataFim->format("H:i");

                        if ($agenda['status'] == "Agendado") {
                            $class_icon_s = "fa-regular fa-calendar-check verde";
                            $class_status = "status verde";
                        } elseif ($agenda['status'] == "Em andamento") {
                            $class_icon_s = "fa-regular fa-clock amarelo";
                            $class_status = "status amarelo";
                        } elseif ($agenda['status'] == "Cancelado") {
                            $class_icon_s = "fa-regular fa-circle-xmark vermelho";
                            $class_status = "status vermelho";
                        } elseif ($agenda['status'] == "Concluido") {
                            $class_icon_s = "fa-regular fa-circle-check cinza";
                            $class_status = "status cinza";
                        } else {
                            $class_icon_s = "";
                            $class_status = "status";
                        }

                        echo "<div
                        class='agenda'
                        tabindex='0'
                        role='button'
                        aria-label='Consultar agendamento: " .
                            htmlspecialchars($agenda['titulo_agenda'], ENT_QUOTES, 'UTF-8') . "'
                        data-id-usuario='" .
                            htmlspecialchars($agenda['id_usuario'], ENT_QUOTES, 'UTF-8') . "'
                        data-id-agenda='" .
                            htmlspecialchars($agenda['id_agenda'], ENT_QUOTES, 'UTF-8') . "'
                        data-status='" .
                            htmlspecialchars($agenda['status'], ENT_QUOTES, 'UTF-8') . "'
                        data-class-status='" .
                            htmlspecialchars($class_status, ENT_QUOTES, 'UTF-8') . "'
                        data-icon-status='" .
                            htmlspecialchars($class_icon_s, ENT_QUOTES, 'UTF-8') . "'
                        data-titulo='" .
                            htmlspecialchars($agenda['titulo_agenda'], ENT_QUOTES, 'UTF-8') . "'
                        data-data-fim='" .
                            htmlspecialchars($dataFim_f, ENT_QUOTES, 'UTF-8') . "'
                        data-hora-fim='" .
                            htmlspecialchars($horaFim_f, ENT_QUOTES, 'UTF-8') . "'
                        data-sala='" .
                            htmlspecialchars($agenda['nome_sala'], ENT_QUOTES, 'UTF-8') . " - " .
                            htmlspecialchars($agenda['numero'], ENT_QUOTES, 'UTF-8') . "'
                        data-data-ini='" .
                            htmlspecialchars($dataIni_f, ENT_QUOTES, 'UTF-8') . "'
                        data-hora-ini='" .
                            htmlspecialchars($horaIni_f, ENT_QUOTES, 'UTF-8') . "'
                        data-usuario='" .
                            htmlspecialchars($agenda['nome'], ENT_QUOTES, 'UTF-8') . "'
                        data-descricao='" .
                            htmlspecialchars($agenda['descricao'], ENT_QUOTES, 'UTF-8') . "'
                        data-email='" .
                            htmlspecialchars($agenda['email'], ENT_QUOTES, 'UTF-8') . "'
                    >";

                        echo "<h4>" .
                            htmlspecialchars($agenda['titulo_agenda'], ENT_QUOTES, 'UTF-8') .
                            "</h4>";

                        echo "<p><i class='fa-solid fa-door-open' aria-hidden='true'></i> " .
                            htmlspecialchars($agenda['nome_sala'], ENT_QUOTES, 'UTF-8') .
                            " - " .
                            htmlspecialchars($agenda['numero'], ENT_QUOTES, 'UTF-8') .
                            "</p>";

                        echo "<div class='data'>
                        <i class='fa-regular fa-calendar' aria-hidden='true'></i>
                        <p>" . htmlspecialchars($dataIni_f, ENT_QUOTES, 'UTF-8') .
                            " às " .
                            htmlspecialchars($horaIni_f, ENT_QUOTES, 'UTF-8') .
                            " até " .
                            htmlspecialchars($horaFim_f, ENT_QUOTES, 'UTF-8') .
                            "</p>
                    </div>";

                        echo "<span class='" .
                            htmlspecialchars($class_status, ENT_QUOTES, 'UTF-8') .
                            "'>
                        <i class='" .
                            htmlspecialchars($class_icon_s, ENT_QUOTES, 'UTF-8') .
                            "'></i>" .
                            htmlspecialchars($agenda['status'], ENT_QUOTES, 'UTF-8') .
                            "</span>";

                        echo "</div>";
                    }
                } else {
                    echo "<div class='estado-vazio'>
                            <i class='fa-regular fa-calendar-xmark' aria-hidden='true'></i>
                            <h4>Nenhum agendamento encontrado</h4>
                            <br>
                            <p>
                              Você ainda não tem agendamentos para consultar.
                              Que tal criar um novo?
                            </p>
                            <br>
                            <button type='button'onclick=\"document.getElementById('modal_add_event').showModal()\">Criar agendamento</button>
                          </div>";
                }
                ?>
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
                                    $nomeSala = htmlspecialchars(
                                        $sala['nome_sala'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                    $numeroSala = htmlspecialchars(
                                        (string) $sala['numero'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                    $totalImgs = count($imgs);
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
                                                        $url = htmlspecialchars(
                                                            img_sala_url($caminho),
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        );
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
                                            data-status="<?= (int) $sala['status_sala'] ?>"
                                            data-numero="<?= $numeroSala ?>"
                                            data-andar="<?= (int) $sala['andar'] ?>"
                                            data-capacidade="<?= (int) $sala['capacidade'] ?>"
                                            data-descricao="<?= htmlspecialchars($sala['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            data-equipamentos="<?= htmlspecialchars(
                                                                    json_encode($dadosEquipamentos, JSON_UNESCAPED_UNICODE),
                                                                    ENT_QUOTES,
                                                                    'UTF-8'
                                                                ) ?>">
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
    <dialog id="modal_add_event">

        <?php include("../../includes/mensagem.php") ?>

        <div class="div_header">
            <h3>Adicionando evento</h3>
            <button class="btn_modal_close" type="button" onclick="document.getElementById('modal_add_event').close()">&#88;</button>
        </div>
        <form action="../../script/nova_agenda.php" method="post" onsubmit="return confirm('Você tem certeza que deseja agendar esse evento?')">
            <label class="info_titulo">
                Título: <br>
                <input type="text" name="titulo"
                    value="<?= htmlspecialchars($_SESSION['form']['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
            <label class="info_sala">
                Sala: <br>
                <select name="sala" required>
                    <?php
                    if (count($salas) > 0) {
                        foreach ($salas as $sala) {
                            if ($_SESSION['form']['sala'] == $sala['id_sala']) {
                                $select = "selected";
                            } else {
                                $select = '';
                            }

                            echo "<option value='" .
                                htmlspecialchars($sala['id_sala'], ENT_QUOTES, 'UTF-8') .
                                "' {$select}>" .
                                htmlspecialchars($sala['nome_sala'], ENT_QUOTES, 'UTF-8') .
                                " - " .
                                htmlspecialchars($sala['numero'], ENT_QUOTES, 'UTF-8') .
                                "</option>";
                        }
                    } else {
                        echo "<option value='0'>Nenhuma sala foi encontrada</option>";
                    }
                    ?>
                </select>
            </label>
            <label class="info_data_ini">
                Data Inicial: <br>
                <input type="date" name="data_inicio"
                    value="<?= htmlspecialchars($_SESSION['form']['data_inicio'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
            <label class="info_hora_ini">
                Horário Inicial:
                <input type="time" name="hora_inicio"
                    value="<?= htmlspecialchars($_SESSION['form']['hora_inicio'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
            <label class="info_data_fim">
                Data Final: <br>
                <input type="date" name="data_final"
                    value="<?= htmlspecialchars($_SESSION['form']['data_final'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
            <label class="info_hora_fim">
                Horário Final:
                <input type="time" name="hora_final"
                    value="<?= htmlspecialchars($_SESSION['form']['hora_final'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
            <label class="info_descr">
                Descrição: <br>
                <textarea name="descricao" placeholder="Descreva o seu evento...">
                        <?= htmlspecialchars($_SESSION['form']['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </textarea>
            </label>
            <strong class="msg_erro"><?php if (isset($msgErro)) echo $msgErro ?></strong>
            <strong class="msg_ok"><?php if (isset($msgOk)) echo $msgOk ?></strong>
            <div class="box_button">
                <button type="button" class="vermelho" aria-label="Fechar janela" onclick="document.getElementById('modal_add_event').close()">Cancelar</button>
                <button type="submit" class="button verde">Adicionar evento</button>
            </div>
        </form>
    </dialog>
    <dialog id="modal_list_event">
        <div class="div_header">
            <h3>Informações do agendamento</h3>
            <button class="btn_modal_close" type="button" onclick="document.getElementById('modal_list_event').close()">&#88;</button>
        </div>
        <form class="info_agendamento" method="POST">
            <label class="info_titulo">
                <h4>Título</h4>
                <p id="info_titulo"></p>
            </label>
            <label class="info_status">
                <h4>Status</h4>
                <span class="" id="label_status">
                    <i id="icon_status" class=""></i>
                    <span id="info_status"></span>
                </span>
            </label>
            <label class="info_data_ini">
                <h4>Data de início</h4>
                <p id="info_data_ini"></p>
            </label>
            <label class="info_hora_ini">
                <h4>Hora de início</h4>
                <p id="info_hora_ini"></p>
            </label>
            <label class="info_data_fim">
                <h4>Data do término</h4>
                <p id="info_data_fim"></p>
            </label>
            <label class="info_hora_fim">
                <h4>Hora do término</h4>
                <p id="info_hora_fim"></p>
            </label>
            <label class="info_sala">
                <h4>Sala</h4>
                <p id="info_sala"></p>
            </label>
            <label class="info_descr">
                <h4>Descrição</h4>
                <p id="info_descricao"></p>
            </label>
            <hr class="info_linha">
            <label class="info_usuario">
                <h4>Agendamento do Usuário</h4>
                <p id="info_usuario"></p>
                <small id="info_email"></small>
            </label>
            <input type="hidden" name="id_agenda" id="id_agenda" value="">
            <div class="box_button">
                <button type="button" class="vermelho" id="btn_fechar" onclick="document.getElementById('modal_list_event').close()">Fechar</button>
                <!-- <button type="button" class="amarelo" id="btn_editar" style="display: none;">Editar</button> -->
                <button type="button" class="ver_forte" id="btn_excluir" style="display: none;">Excluir</button>
            </div>
        </form>
    </dialog>
    <?php include("../../includes/modais/modal_info_sala.php"); ?>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <?php include("../../script/agendas.php") ?>
    <script src="../../script/carrossel.js?v=<?= time() ?>"></script>
    <script src="../../script/modal_info_sala.js?v=<?= time() ?>"></script>
</body>

</html>