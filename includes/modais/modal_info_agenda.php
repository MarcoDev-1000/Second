<dialog id="modal_list_event">
    <div class="div_header">
        <h3>Informações do agendamento</h3>
        <button class="btn_modal_close" type="button" onclick="document.getElementById('modal_list_event').close()">&#88;</button>
    </div>
    <form class="info_agendamento" method="POST">
        <label class="info_titulo">
            <h4>Título</h4>
            <p id="info_titulo"></p>
        </label>
        <label class="info_status">
            <h4>Status</h4>
            <span class="" id="label_status">
                <i id="icon_status" class=""></i>
                <span id="info_status"></span>
            </span>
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
        <input type="hidden" name="id_agenda" id="id_agenda" value="">
        <div class="box_button">
            <button type="button" class="vermelho" id="btn_fechar" onclick="document.getElementById('modal_list_event').close()">Fechar</button>
            <!-- <button type="button" class="amarelo" id="btn_editar" style="display: none;">Editar</button> -->
            <button type="button" class="ver_forte" id="btn_excluir" style="display: none;">Excluir</button>
        </div>
    </form>
</dialog>