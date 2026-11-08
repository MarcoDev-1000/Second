<?php
require_once __DIR__ . "/../../script/funcoes.php";

$csrf = $_SESSION['csrf_gerenciar'];

?>

<dialog id="dialog_equipamentos" class="dialog_editar" aria-labelledby="titulo_equipamentos">
    <form action="../../script/edit/editar_equipamento.php" method="POST" id="form_equipamentos" class="form_dialog" onsubmit="return confirm('Deseja realmente salvar as alterações?');">
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="id" id="id_equipamentos">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <div class="dialog_cabecalho">
            <div>
                <h2 id="titulo_equipamentos">Editar equipamento</h2>
                <p>Altere os dados do equipamento abaixo.</p>
            </div>
            <button type="button" class="dialog_fechar" data-fechar-modal="equipamentos" aria-label="Fechar edição">&times;</button>
        </div>

        <div class="campos_edicao">

            <div class="campo_dialog">
                <label for="equipamento_nome">Nome do equipamento</label>
                <input type="text" id="equipamento_nome" name="nome" maxlength="50" required>
            </div>
            <div class="campo_dialog">
                <label for="equipamento_categoria">Categoria</label>
                <input type="text" id="equipamento_categoria" name="categoria" maxlength="50" required>
            </div>
            <div class="campo_dialog">
                <label for="equipamento_especificacoes">Especificações</label>
                <textarea id="equipamento_especificacoes" name="especificacoes" rows="3" maxlength="255"></textarea>
            </div>
            <div class="campo_dialog">
                <label for="equipamento_status">Status</label>
                <select id="equipamento_status" name="status" required>
                    <option value="1">Ativo</option>
                    <option value="0">Inativo</option>
                </select>
            </div>
        </div>

        <div class="info_status">
            <h3>Atenção!</h3>
            <p>Ao mudar o status de um elemento, ele pode se tornar indisponível para uso no sistema.</p>
        </div>

        <div class="dialog_acoes">
            <button type="button" class="dialog_cancelar" data-fechar-modal="equipamentos">Cancelar</button>
            <button type="submit" class="dialog_salvar">
                <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
            </button>
        </div>
    </form>
</dialog>