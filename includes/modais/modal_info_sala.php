<dialog id="modal_info_sala">
    <div class="div_header">
        <h3>Informações da sala</h3>
        <button class="btn_modal_close" type="button"
            onclick="document.getElementById('modal_info_sala').close()">&#88;</button>
    </div>

    <form class="info_sala" method="POST">
        <label class="info_nome">
            <h4>Nome da sala</h4>
            <p id="info_nome_sala"></p>
        </label>

        <label class="info_status">
            <h4>Status</h4>
            <span id="label_status_sala">
                <span id="info_status_sala"></span>
            </span>
        </label>

        <label class="info_numero">
            <h4>Número</h4>
            <p id="info_numero_sala"></p>
        </label>

        <label class="info_andar">
            <h4>Andar</h4>
            <p id="info_andar_sala"></p>
        </label>

        <label class="info_capacidade">
            <h4>Capacidade</h4>
            <p id="info_capacidade_sala"></p>
        </label>

        <label class="info_descricao">
            <h4>Descrição</h4>
            <p id="info_descricao_sala"></p>
        </label>

        <hr class="info_linha">

        <label class="info_equipamentos">
            <h4>Equipamentos disponíveis</h4>
            <div id="info_equipamentos_sala"></div>
        </label>

        <div class="box_button">
            <button type="button" class="vermelho"
                onclick="document.getElementById('modal_info_sala').close()">
                Fechar
            </button>
        </div>
    </form>
</dialog>