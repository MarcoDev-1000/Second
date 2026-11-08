<?php
require_once __DIR__ . "/../../script/funcoes.php";

$csrf = $_SESSION['csrf_gerenciar'];

?>

<dialog id="dialog_setores" class="dialog_editar" aria-labelledby="titulo_setores">
    <form action="../../script/edit/editar_setor.php" method="POST" id="form_setores" class="form_dialog" onsubmit="return confirm('Deseja realmente salvar as alterações?');">
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="id" id="id_setores">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <div class="dialog_cabecalho">
            <div>
                <h2 id="titulo_setores">Editar setor</h2>
                <p>Altere os dados do setor abaixo.</p>
            </div>
            <button type="button" class="dialog_fechar" data-fechar-modal="setores" aria-label="Fechar edição">&times;</button>
        </div>

        <div class="campos_edicao">

            <div class="campo_dialog">
                <label for="setor_nome">Nome do setor</label>
                <input type="text" id="setor_nome" name="nome" maxlength="50" required>
            </div>
            <div class="campo_dialog">
                <label for="setor_status">Status</label>
                <select id="setor_status" name="status" required>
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
            <button type="button" class="dialog_cancelar" data-fechar-modal="setores">Cancelar</button>
            <button type="submit" class="dialog_salvar">
                <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
            </button>
        </div>
    </form>
</dialog>