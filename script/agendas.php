<script>
    const erro = params.get('erro');
    const dialog = document.getElementById('modal_add_event');

    if (erro && dialog) {
        dialog.showModal();
    }

    const agendas = document.querySelectorAll(".agenda");
    const modal = document.getElementById("modal_list_event");
    const formulario = document.querySelector(".info_agendamento");
    const idAgendaInput = document.getElementById("id_agenda");
    /* const btnEditar = document.getElementById("btn_editar"); */
    const btnExcluir = document.getElementById("btn_excluir");
    const idUsuarioLogado = <?= json_encode((int)($_SESSION['id_usuario'] ?? 0)) ?>;
    agendas.forEach(function(agenda) {
        agenda.addEventListener("click", function() {
            const idAgenda = agenda.dataset.idAgenda;
            const idCriador = Number(agenda.dataset.idUsuario);
            idAgendaInput.value = idAgenda;
            document.getElementById("info_titulo").textContent = agenda.dataset.titulo;
            document.getElementById("info_status").textContent = agenda.dataset.status;
            document.getElementById("label_status").className = agenda.dataset.classStatus;
            document.getElementById("icon_status").className = agenda.dataset.iconStatus;
            document.getElementById("info_data_ini").textContent = agenda.dataset.dataIni;
            document.getElementById("info_hora_ini").textContent = agenda.dataset.horaIni;
            document.getElementById("info_data_fim").textContent = agenda.dataset.dataFim;
            document.getElementById("info_hora_fim").textContent = agenda.dataset.horaFim;
            document.getElementById("info_sala").textContent = agenda.dataset.sala;
            document.getElementById("info_descricao").textContent = agenda.dataset.descricao;
            document.getElementById("info_usuario").textContent = agenda.dataset.usuario;
            document.getElementById("info_email").textContent = agenda.dataset.email;
            const ehCriador = idCriador === idUsuarioLogado;
            /* btnEditar.style.display = ehCriador ? "inline-block" : "none"; */
            btnExcluir.style.display = ehCriador ? "inline-block" : "none";
            modal.showModal();
        });
    });

    /*  btnEditar.addEventListener("click", function() {
         const idAgenda = idAgendaInput.value;
         window.location.href = "../../script/edit/editar_agenda.php?id=" + encodeURIComponent(idAgenda);
     }) */
    ;

    btnExcluir.addEventListener("click", function() {
        const idAgenda = idAgendaInput.value;
        if (!confirm("Tem certeza que deseja excluir esta agenda?")) {
            return;
        }
        formulario.action = "../../script/delete/excluir_agenda.php";
        formulario.method = "POST";
        formulario.submit();
    });
</script>