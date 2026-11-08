<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

$stmt_agendas = $conn->prepare("SELECT a.id_agenda, a.titulo_agenda, a.status, a.data_ini, a.data_fim, a.descricao, s.nome_sala, s.numero FROM agenda a
                                INNER JOIN salas s
                                ON s.id_sala = a.id_sala
                                WHERE a.id_usuario = ?
                                ORDER BY data_ini ASC");
$stmt_agendas->bind_param("i", $_SESSION['id_usuario']);
$stmt_agendas->execute();
$result = $stmt_agendas->get_result();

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
            <?php while ($agendas = $result->fetch_assoc()): ?>
                <section id="agenda_agendado">
                    <?php $agenda_por_status = array_filter(
                        $agendas,
                        fn($agenda) => $agendas['status'] === 'Agendado'
                    );
                    ?>
                    <?php if (empty($agenda_por_status)): ?>
                        <p>Você não tem nenhum agendamento pendente no momento</p>
                    <?php else: ?>
                        <p>Você tem</p>
                    <?php endif; ?>
                </section>
            <?php endwhile ?>
        </section>
    </main>
</body>

</html>