<?php

$id_sala = (int)($_GET['id'] ?? 0);

$csrf = $_SESSION['csrf_gerenciar'];

$sql = "SELECT
            e.id_equip,
            e.nome_equip,
            e.categ,
            e.espec,
            e.status_equip,
            se.quantidade
        FROM sala_equipamentos se
        INNER JOIN equipamentos e
            ON se.id_equip = e.id_equip
        WHERE se.id_sala = ?
        ORDER BY e.nome_equip ASC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log('Erro ao preparar consulta de equipamentos: ' . $conn->error);
    http_response_code(500);
    exit('Não foi possível carregar os equipamentos.');
}

$stmt->bind_param("i", $id_sala);

if (!$stmt->execute()) {
    error_log('Erro ao consultar equipamentos: ' . $stmt->error);
    http_response_code(500);
    exit('Não foi possível carregar os equipamentos.');
}

$result_equipamentos = $stmt->get_result();
?>
<dialog id="dialog_sala_equip" class="dialog_editar" aria-labelledby="titulo_sala_equip">
    <form action="../../script/edit/editar_equipamento.php" method="POST" id="form_equipamentos" class="form_dialog" onsubmit="return confirm('Deseja realmente salvar as alterações?');">
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="id" id="id_equipamentos">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <div class="dialog_cabecalho">
            <div>
                <h2 id="titulo_equipamentos">Editar equipamento</h2>
                <p>Altere os dados do equipamento abaixo.</p>
            </div>
            <button type="button" class="dialog_fechar" data-fechar-modal="sala_equip" aria-label="Fechar edição">&times;</button>
        </div>
        <div class="campo_edicao">
            <?php if ($result_equipamentos->num_rows > 0): ?>

                <?php while ($equipamento = $result_equipamentos->fetch_assoc()): ?>

                    <div class="equipamento">
                        <strong><?= e($equipamento['nome_equip']) ?></strong>
                        <p>Categoria: <?= e($equipamento['categ']) ?></p>
                        <p>Quantidade: <?= (int)$equipamento['quantidade'] ?></p>
                        <p>Especificações: <?= e($equipamento['espec']) ?></p>
                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Esta sala não possui equipamentos cadastrados.</p>

            <?php endif; ?>
        </div>
</dialog>