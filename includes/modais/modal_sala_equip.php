<?php
require_once __DIR__ . "/../../script/funcoes.php";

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
<dialog id="dialog_sala_equip" class="dialog_editar"
    aria-labelledby="titulo_sala_equip">
    <div class="form_dialog">
        <div class="dialog_cabecalho">
            <div>
                <h2 id="titulo_sala_equip">Equipamentos da sala</h2>
                <p id="nome_sala_equip">Gerencie os equipamentos desta sala.</p>
            </div>
            <button type="button" class="dialog_fechar"
                data-fechar-modal="sala_equip"
                aria-label="Fechar">&times;</button>
        </div>
        <input type="hidden" id="id_sala_equip">
        <div id="lista_equipamentos_sala" class="campo_edicao">
            <p>Carregando equipamentos...</p>
        </div>
        <hr>
        <h3>Adicionar equipamento</h3>
        <form id="form_adicionar_equipamento">
            <input type="hidden" name="acao" value="adicionar">
            <input type="hidden" name="id_sala" id="id_sala_adicionar">
            <input type="hidden" name="csrf_token"
                value="<?= e($_SESSION['csrf_gerenciar']) ?>">
            <div class="campo">
                <label for="id_equip_adicionar">Equipamento</label>
                <select name="id_equip" id="id_equip_adicionar" required>
                    <option value="">Selecione um equipamento</option>
                </select>
            </div>
            <div class="campo">
                <label for="quantidade_equip">Quantidade</label>
                <input type="number" name="quantidade"
                    id="quantidade_equip" min="1" value="1" required>
            </div>
            <button type="submit" class="btn_principal verde">
                Adicionar à sala
            </button>
        </form>
        <p><strong id="mensagem_equipamentos_sala" role="status"></strong></p>
    </div>
</dialog>