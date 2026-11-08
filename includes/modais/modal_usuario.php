<?php
require_once __DIR__ . "/../../script/funcoes.php";

$csrf = $_SESSION['csrf_gerenciar'];

$setoresAtivos = [];
$resultadoSetores = $conn->query('SELECT id_setor, nome_set FROM setores WHERE status_set <> 0 ORDER BY nome_set');
if ($resultadoSetores) {
    while ($setor = $resultadoSetores->fetch_assoc()) {
        $setoresAtivos[] = $setor;
    }
}
?>

<dialog id="dialog_usuarios" class="dialog_editar" aria-labelledby="titulo_usuarios">
    <form action="../../script/edit/editar_usuario.php" method="POST" id="form_usuarios" class="form_dialog" onsubmit="return confirm('Deseja realmente salvar as alterações?');">
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="tipo" value="usuarios">
        <input type="hidden" name="id" id="id_usuarios">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <div class="dialog_cabecalho">
            <div>
                <h2 id="titulo_usuarios">Editar usuário</h2>
                <p>Altere os dados do usuário abaixo.</p>
            </div>
            <button type="button" class="dialog_fechar" data-fechar-modal="usuarios" aria-label="Fechar edição">&times;</button>
        </div>

        <div class="campos_edicao">

            <div class="campo_dialog">
                <label for="usuario_nome">Nome completo</label>
                <input type="text" id="usuario_nome" name="nome" maxlength="100" required>
            </div>
            <div class="campo_dialog">
                <label for="usuario_email">E-mail</label>
                <input type="email" id="usuario_email" name="email" maxlength="150" required>
            </div>
            <div class="campo_dialog">
                <label for="usuario_tel">Telefone</label>
                <input type="tel" id="usuario_tel" name="tel" maxlength="11">
            </div>
            <div class="campo_dialog">
                <label for="usuario_setor">Setor</label>
                <select id="usuario_setor" name="id_setor" required>
                    <option value="">Selecione um setor</option>
                    <?php foreach ($setoresAtivos as $setor): ?>
                        <option value="<?= (int)$setor['id_setor'] ?>"><?= e($setor['nome_set']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo_dialog">
                <label for="usuario_permissao">Permissão</label>
                <select id="usuario_permissao" name="adm_permissao" required>
                    <option value="0">Usuário comum</option>
                    <option value="1">Administrador</option>
                </select>
            </div>
            <div class="campo_dialog">
                <label for="usuario_status">Status</label>
                <select id="usuario_status" name="status" required>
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
            <button type="button" class="dialog_cancelar" data-fechar-modal="usuarios">Cancelar</button>
            <button type="submit" class="dialog_salvar">
                <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
            </button>
        </div>
    </form>
</dialog>