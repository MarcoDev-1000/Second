<?php
require_once __DIR__ . "/../../script/funcoes.php";

if (!isset($salas)) {
    $salas = [];
}

$salas = array_filter($salas, function ($sala) {
    return $sala['status_sala'] !== 'Manutenção' && $sala['status_sala'] !== 'Ocupado';
});

?>
<dialog id="modal_add_event">

    <?php include("../../includes/mensagem.php") ?>

    <div class="div_header">
        <h3>Adicionando evento</h3>
        <button class="btn_modal_close" type="button" onclick="document.getElementById('modal_add_event').close()">&#88;</button>
    </div>
    <form action="../../script/create/nova_agenda.php" method="post" onsubmit="return confirm('Você tem certeza que deseja agendar esse evento?')">
        <label class="info_titulo">
            Título: <br>
            <input type="text" name="titulo"
                value="<?= e($_SESSION['form']['titulo'] ?? '') ?>" required>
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
                            e($sala['id_sala']) .
                            "' {$select}>" .
                            e($sala['nome_sala']) .
                            " - " .
                            e($sala['numero']) .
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
                value="<?= e($_SESSION['form']['data_inicio'] ?? '') ?>" required>
        </label>
        <label class="info_hora_ini">
            Horário Inicial:
            <input type="time" name="hora_inicio"
                value="<?= e($_SESSION['form']['hora_inicio'] ?? '') ?>" required>
        </label>
        <label class="info_data_fim">
            Data Final: <br>
            <input type="date" name="data_final"
                value="<?= e($_SESSION['form']['data_final'] ?? '') ?>" required>
        </label>
        <label class="info_hora_fim">
            Horário Final:
            <input type="time" name="hora_final"
                value="<?= e($_SESSION['form']['hora_final'] ?? '') ?>" required>
        </label>
        <label class="info_descr">
            Descrição: <br>
            <textarea name="descricao" placeholder="Descreva o seu evento...">
                    <?= e($_SESSION['form']['descricao'] ?? '') ?>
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