<?php

require_once __DIR__ . "/../../script/conexao.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
/* if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login/login.php");
    exit;
} */

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    require_once __DIR__ . "/../../script/nova_agenda.php";
}

$result_salas = $conn->query("SELECT * FROM salas ORDER BY numero ASC");
$result_agendas = $conn->query("SELECT a.titulo_agenda, a.status, a.data_ini, a.data_fim, a.descricao, s.nome_sala, s.numero, u.id_usuario, u.nome, u.email FROM agenda a
                                INNER JOIN salas s
                                ON s.id_sala = a.id_sala
                                INNER JOIN usuarios u
                                ON u.id_usuario = a.id_usuario
                                ORDER BY data_ini ASC");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Firjan</title>
    <link rel="stylesheet" href="/Second/css/union.css">
    <link rel="stylesheet" href="/Second/css/styleIndex.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_user.php") ?>
    <main>
        <h2>Bem vindo, <?php echo htmlspecialchars($_SESSION['nome'] ?? "Visitante", ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <button onclick="document.getElementById('modal_add_event').showModal()">Criar agendamento</button>
        <dialog id="modal_add_event">
            <div class="div_header">
                <h3>Adicionando evento</h3>
                <button onclick="document.getElementById('modal_add_event').close()">&#88;</button>
            </div>
            <form action="" method="post">
                <label class="info_titulo">
                    Título: <br>
                    <input type="text" name="titulo" required>
                </label>
                <label class="info_sala">
                    Sala: <br>
                    <input type="text" list="list_sala" name="sala" required>
                    <datalist id="list_sala">
                        <?php while ($row_sl = $result_salas->fetch_assoc()) {
                            echo "<option value='{$row_sl['id_sala']}'>{$row_sl['nome_sala']} - {$row_sl['numero']}</option>";
                        } ?>
                    </datalist>
                </label>
                <label class="info_data_ini">
                    Data Inicial: <br>
                    <input type="date" name="data_inicio" required>
                </label>
                <label class="info_hora_ini">
                    Horário Inicial:
                    <input type="time" name="hora_inicio" required>
                </label>
                <label class="info_data_fim">
                    Data Final: <br>
                    <input type="date" name="data_final" required>
                </label>
                <label class="info_hora_fim">
                    Horário Final:
                    <input type="time" name="hora_final" required>
                </label>
                <label class="info_descr">
                    Descrição: <br>
                    <textarea type="text" name="descricao" placeholder="Descreva o seu evento..."></textarea>
                </label>
                <strong class="msg_erro"><?php if (isset($msgErro)) echo $msgErro ?></strong>
                <strong class="msg_ok"><?php if (isset($msgOk)) echo $msgOk ?></strong>
                <div class="box_button">
                    <button type="button" class="vermelho" onclick="document.getElementById('modal_add_event').close()">Cancelar</button>
                    <button type="submit" class="verde">Adicionar</button>
                </div>
            </form>
        </dialog>
        <dialog id="modal_list_event">
            <div class="div_header">
                <h3>Informações do agendamento</h3>
                <button type="button" onclick="document.getElementById('modal_list_event').close()">&#88;</button>
            </div>
            <div class="info_agendamento">
                <label class="info_titulo">
                    <h4>Título</h4>
                    <p id="info_titulo"></p>
                </label>
                <label class="info_status">
                    <h4>Status</h4>
                    <p class="" id="info_status"></p>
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
                <div class="box_button">
                    <button type="button" class="info_button vermelho" onclick="document.getElementById('modal_list_event').close()">Fechar</button>
                </div>
            </div>
        </dialog>
        <br>
        <br>
        <section class="agendas">
            <?php
            if ($result_agendas->num_rows > 0) {
                while ($row_ag = $result_agendas->fetch_assoc()) {
                    $dataIni = new DateTime($row_ag['data_ini']);
                    $dataFim = new DateTime($row_ag['data_fim']);

                    $dataIni_f = $dataIni->format("d/m/Y");
                    $dataFim_f = $dataFim->format("d/m/Y");
                    $horaIni_f = $dataIni->format("H:i");
                    $horaFim_f = $dataFim->format("H:i");

                    if ($row_ag['status'] == "Agendado") {
                        $class_status = "status verde";
                    } elseif ($row_ag['status'] == "Em andamento") {
                        $class_status = "status amarelo";
                    } elseif ($row_ag['status'] == "Cancelado") {
                        $class_status = "status vermelho";
                    } else {
                        $class_status = '';
                    }

                    echo "<div
                           class='agenda'
                           data-status='" . htmlspecialchars($row_ag['status'], ENT_QUOTES, 'UTF-8') . "'
                           data-class-status='" . $class_status . "'
                           data-titulo='" . htmlspecialchars($row_ag['titulo_agenda'], ENT_QUOTES, 'UTF-8') . "'
                           data-data-fim='" . htmlspecialchars($dataFim_f, ENT_QUOTES, 'UTF-8') . "'
                           data-hora-fim='" . htmlspecialchars($horaFim_f, ENT_QUOTES, 'UTF-8') . "'
                           data-sala='" . htmlspecialchars($row_ag['nome_sala'], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row_ag['numero'], ENT_QUOTES, 'UTF-8') . "'
                           data-data-ini='" . htmlspecialchars($dataIni_f, ENT_QUOTES, 'UTF-8') . "'
                           data-hora-ini='" . htmlspecialchars($horaIni_f, ENT_QUOTES, 'UTF-8') . "'
                           data-usuario='" . htmlspecialchars($row_ag['nome'], ENT_QUOTES, 'UTF-8') . "'
                           data-descricao='" . htmlspecialchars($row_ag['descricao'], ENT_QUOTES, 'UTF-8') . "'
                           data-email='" . htmlspecialchars($row_ag['email'], ENT_QUOTES, 'UTF-8') . "'
                        >
                         <h4>" . htmlspecialchars($row_ag['titulo_agenda'], ENT_QUOTES, 'UTF-8') . "</h4>
                         <small>" . htmlspecialchars($row_ag['nome_sala'], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row_ag['numero'], ENT_QUOTES, "UTF-8") . "</small>
                         <div class='data'>
                              <i class='fa-regular fa-calendar'></i> " . htmlspecialchars($dataIni_f, ENT_QUOTES, 'UTF-8') . ", às " . htmlspecialchars($horaIni_f, ENT_QUOTES, "UTF-8") . "</div>
                         <span class='" . $class_status . "'>" . htmlspecialchars($row_ag['status'], ENT_QUOTES, 'UTF-8') . "</span>
                         </div>";
                }
            } else {
                echo "<p>Nenhum agendamento disponível até o momento...</p>";
            }
            ?>
        </section>
        <section class="conteudo">
            <h3 class="titulo">Salas deste andar</h3>
            <hr>
            <div class="salas">
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                    <?php
                    if ($result_salas->num_rows > 0) {
                        while ($row_sl = $result_salas->fetch_assoc()) {
                            echo "balsbal";
                        }
                    } else {
                        echo "<p>Nenhuma sala foi cadastrada, contate ao seu administrador</p>";
                    }
                    ?>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
                <div class="sala">
                    <h4>Sala de aula</h4>
                    <p>105</p>
                </div>
            </div>
        </section>
    </main>
    <script>
        const agendas = document.querySelectorAll(".agenda");
        agendas.forEach(function(agenda) {
            agenda.addEventListener("click", function() {
                document.getElementById("info_titulo").textContent = agenda.dataset.titulo;
                document.getElementById("info_status").textContent = agenda.dataset.status;
                document.getElementById("info_status").className = agenda.dataset.classStatus;
                document.getElementById("info_data_ini").textContent = agenda.dataset.dataIni;
                document.getElementById("info_hora_ini").textContent = agenda.dataset.horaIni;
                document.getElementById("info_data_fim").textContent = agenda.dataset.dataFim;
                document.getElementById("info_hora_fim").textContent = agenda.dataset.horaFim;
                document.getElementById("info_sala").textContent = agenda.dataset.sala;
                document.getElementById("info_descricao").textContent = agenda.dataset.descricao;
                document.getElementById("info_usuario").textContent = agenda.dataset.usuario;
                document.getElementById("info_email").textContent = agenda.dataset.email;
                document.getElementById("modal_list_event").showModal();
            })
        });
    </script>
</body>

</html>