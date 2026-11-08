<?php
require_once __DIR__ . "/../../script/funcoes.php";

$csrf = $_SESSION['csrf_gerenciar'];

?>

<dialog id="dialog_salas" class="dialog_editar" aria-labelledby="titulo_salas">
    <form action="../../script/edit/editar_sala.php" method="POST" id="form_salas" class="form_dialog" onsubmit="return confirm('Deseja realmente salvar as alterações?');">
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="id" id="id_salas">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <div class="dialog_cabecalho">
            <div>
                <h2 id="titulo_salas">Editar sala</h2>
                <p>Altere os dados da sala abaixo.</p>
            </div>
            <button type="button" class="dialog_fechar" data-fechar-modal="salas" aria-label="Fechar edição">&times;</button>
        </div>

        <div class="campos_edicao">

            <div class="campo_dialog">
                <label for="sala_nome">Nome da sala</label>
                <input type="text" id="sala_nome" name="nome" maxlength="100" required>
            </div>
            <div class="campo_dialog">
                <label for="sala_numero">Número</label>
                <input type="number" id="sala_numero" name="numero" required>
            </div>
            <div class="campo_dialog">
                <label for="sala_andar">Andar</label>
                <input type="number" id="sala_andar" name="andar" min="0" required>
            </div>
            <div class="campo_dialog">
                <label for="sala_capacidade">Capacidade</label>
                <input type="number" id="sala_capacidade" name="capacidade" min="0" required>
            </div>
            <div class="campo_dialog">
                <label for="sala_descricao">Descrição</label>
                <textarea id="sala_descricao" name="descricao" rows="3" maxlength="255"></textarea>
            </div>
            <div class="campo_dialog">
                <label for="sala_status">Status</label>
                <select id="sala_status" name="status" required>
                    <option value="Ativo">Ativo</option>
                    <option value="Manutenção">Manutenção</option>
                    <option value="Inativo">Inativo</option>
                </select>
            </div>
        </div>

        <div class="info_status">
            <h3>Atenção!</h3>
            <p>Ao mudar o status de um elemento, ele pode se tornar indisponível para uso no sistema.</p>
        </div>

        <div class="dialog_acoes">
            <button type="button" class="dialog_cancelar" data-fechar-modal="salas">Cancelar</button>
            <button type="submit" class="dialog_salvar">
                <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
            </button>
        </div>
    </form>
</dialog>