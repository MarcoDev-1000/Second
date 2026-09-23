<?php

require_once __DIR__ . "/../../script/conexao.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
/* if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login/login.php");
    exit;
} */

$result_salas = $conn->query("SELECT id_sala, nome_sala, numero FROM salas ORDER BY numero ASC");
$result_agendas = $conn->query("SELECT a.id_agenda, a.titulo_agenda, a.status, a.data_ini, a.data_fim, a.descricao, s.nome_sala, s.numero, u.id_usuario, u.nome, u.email FROM agenda a
                                INNER JOIN salas s
                                ON s.id_sala = a.id_sala
                                INNER JOIN usuarios u
                                ON u.id_usuario = a.id_usuario");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Firjan</title>
    <link rel="stylesheet" href="/PurpleChairSenai/css/union.css">
    <link rel="stylesheet" href="/PurpleChairSenai/css/styleIndex.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_user.php") ?>
    <main>
        <h2>Bem vindo, <?php echo htmlspecialchars($_SESSION['nome'] ?? "Visitante", ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <button onclick="document.getElementById('modal_add_event').showModal()">Adicionar evento</button>
        <dialog id="modal_add_event">
            <div class="div_header">
                <h2>Adicionando evento</h2>
                <button onclick="document.getElementById('modal_add_event').close()">&#88;</button>
            </div>
            <form action="/PurpleChairSenai/script/nova_agenda.php" method="post">
                <label class="titulo">
                    Título: <br>
                    <input type="text" name="titulo" required>
                </label>
                <label class="sala">
                    Sala: <br>
                    <input type="text" list="list_sala" name="sala" required>
                    <datalist id="list_sala">
                        <?php while ($row = $result_salas->fetch_assoc()) {
                            echo "<option value='{$row['id_sala']}'>{$row['nome_sala']} - {$row['numero']}</option>";
                        } ?>
                    </datalist>
                </label>
                <label class="data_ini">
                    Data Inicial: <br>
                    <input type="date" name="data_inicio" required>
                </label>
                <label class="hora_ini">
                    Horário Inicial:
                    <input type="time" name="hora_inicio" required>
                </label>
                <label class="data_fim">
                    Data Final: <br>
                    <input type="date" name="data_final" required>
                </label>
                <label class="hora_fim">
                    Horário Final:
                    <input type="time" name="hora_final" required>
                </label>
                <label class="descr">
                    Descrição: <br>
                    <textarea type="text" name="descricao" placeholder="Descreva o seu evento..."></textarea>
                </label>
                <strong class="msg_erro"><?php echo $_SESSION['erro'] ?? '' ?></strong>
                <strong class="msg_ok"><?php echo $_SESSION['success'] ?? '' ?></strong>
                <div class="box_button">
                    <button type="button" class="vermelho" onclick="document.getElementById('modal_add_event').close()">Cancelar</button>
                    <button type="submit" class="verde">Adicionar</button>
                </div>
            </form>
        </dialog>
        <dialog id="modal_list_event">
            <div class="div_header">
                <h2>Informações do agendamento</h2>
                <button type="button" onclick="document.getElementById('modal_list_event').close()">&#88;</button>
            </div>
            <div class="info_agendamento">
                <h4>Título</h4>
                <p id="info_titulo"></p>
                <h4>Status</h4>
                <p id="info_status"></p>
                <h4>Data de início</h4>
                <p id="info_data_ini"></p>
                <h4>Data do término</h4>
                <p id="info_data_fim"></p>
                <h4>Sala</h4>
                <p id="info_sala"></p>
                <h4>Descrição</h4>
                <p id="info_descricao"></p>
                <hr>
                <h4>Agendamento do Usuário</h4>
                <p id="info_usuario"></p>
                <small id="info_email"></small>
            </div>
        </dialog>
        <br>
        <section class="agendas">
            <?php while ($row = $result_agendas->fetch_assoc()) {
                echo "<div
                           class='agenda'
                           data-status='" . htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') . "'
                           data-titulo='" . htmlspecialchars($row['titulo_agenda'], ENT_QUOTES, 'UTF-8') . "'
                           data-data-fim='" . htmlspecialchars($row['data_fim'], ENT_QUOTES, 'UTF-8') . "'
                           data-sala='" . htmlspecialchars($row['nome_sala'], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row['numero'], ENT_QUOTES, 'UTF-8') . "'
                           data-data-ini='" . htmlspecialchars($row['data_ini'], ENT_QUOTES, 'UTF-8') . "'
                           data-usuario='" . htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8') . "'
                           data-descricao='" . htmlspecialchars($row['descricao'], ENT_QUOTES, 'UTF-8') . "'
                           data-email='" . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') . "'
                        >
                         <h4>" . htmlspecialchars($row['titulo_agenda'], ENT_QUOTES, 'UTF-8') . "</h4>
                         <small>" . htmlspecialchars($row['nome_sala'], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row['numero'], ENT_QUOTES, "UTF-8") . "</small>
                         <div class='data'>
                              <i class='fa-regular fa-calendar'></i> " . htmlspecialchars($row['data_ini'], ENT_QUOTES, 'UTF-8') .
                    "</div>
                         <span class='status verde'>" . htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') . "</span>
                         </div>";
            } ?>
            <div class="agenda">
                <h4>Aula de História</h4>
                <small>Laboratório - 101</small>
                <div class="data">
                    <i class="fa-regular fa-calendar"></i>
                    21/07/2026, às 17:00
                </div>
                <span class="status verde">Agendado</span>
            </div>
            <div class="agenda">
                <h4>Aula de História</h4>
                <small>Laboratório - 101</small>
                <div class="data">
                    <i class="fa-regular fa-calendar"></i>
                    21/07/2026, às 17:00
                </div>
                <span class="status amarelo">Em andamento</span>
            </div>
            <div class="agenda">
                <h4>Aula de História</h4>
                <small>Laboratório - 101</small>
                <div class="data">
                    <i class="fa-regular fa-calendar"></i>
                    21/07/2026, às 17:00
                </div>
                <span class="status vermelho">Cancelado</span>
            </div>
        </section>
        <section class="conteudo">
            <div class="salas">
                <div class="titulo">Salas deste andar</div>
                <div class="galeria">
                    <img src="../../img/img1.jpg">
                    <img src="../../img/img2.jpg">
                    <img src="../../img/img4.jpg">
                    <img src="../../img/img5.jpg">
                    <img src="../../img/img6.jpg">
                    <img src="../../img/img3.jpg">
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
                document.getElementById("info_data_ini").textContent = agenda.dataset.dataIni;
                document.getElementById("info_data_fim").textContent = agenda.dataset.dataFim;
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