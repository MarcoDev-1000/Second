<script src="../../script/funcoes.js"></script>
<script>
    const params = new URLSearchParams(window.location.search);
    if (params.has("erro")) {

        if (params.get("erro") == "email") {
            let titulo = "Erro ao enviar email";
            let msg = "Não foi possível enviar o email para o destinatário";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "sala") {
            let titulo = "Erro ao agendar";
            let msg = "a sala digitada não existe";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "titulo") {
            let titulo = "Erro ao agendar";
            let msg = "O título não pode ficar vazio";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "titulo_longo") {
            let titulo = "Erro ao agendar";
            let msg = "O titulo não pode ser longo demais";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "descricao_longa") {
            let titulo = "Erro ao agendar";
            let msg = "A descrição não pode ser muito longa";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "data_inicio") {
            let titulo = "Erro ao agendar";
            let msg = "Data do início inválida";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "data_final") {
            let titulo = "Erro ao agendar";
            let msg = "Data do final inválida";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "hora_inicio") {
            let titulo = "Erro ao agendar";
            let msg = "horário do início inválida";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "hora_final") {
            let titulo = "Erro ao agendar";
            let msg = "horário do final inválida";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "data_horario") {
            let titulo = "Erro ao agendar";
            let msg = "Data e hora não se relacionam";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "horario") {
            let titulo = "Erro ao agendar";
            let msg = "O horário do fim não pode ser menor do que o horário de início";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "data_passada") {
            let titulo = "Erro ao agendar";
            let msg = "A data informada já passou";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "duracao") {
            let titulo = "Erro ao agendar";
            let msg = "O evento não pode ter mais de 24 horas de duração";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "google_nao_conectado") {
            let titulo = "Não foi possível agendar";
            let msg = "O programa pede para sincronizar a conta com o google para realizar o cadastro, algo que não será obrigatório mais a frente";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "sala_ocupada") {
            let titulo = "Erro ao agendar";
            let msg = "Essa sala já está reservada";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "google_evento") {
            let titulo = "Erro ao agendar";
            let msg = "Não foi possivel criar, salar ou vincular eventos no Google";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "agendamento") {
            let titulo = "Erro ao agendar";
            let msg = "Não foi possível realizar o agendamento";

            showAlert(titulo, msg);
        }

        if (params.get("erro") == "status_conta") {
            let titulo = "Erro ao entrar";
            let msg = "Sua conta está inativa no momento e não é permitido o seu acesso ao sistema";

            showAlert(titulo, msg);
        }
    }
    if (params.has("sucesso")) {

        if (params.get("sucesso") == "agenda_criada") {
            let titulo = "Agendamento concluido";
            let msg = "Agenda criada com sucesso";

            showAlert(titulo, msg);
        }

        if (params.get("sucesso") == "agenda_excluida") {
            let titulo = "Exclusão efetuada";
            let msg = "Agenda excluida com sucesso";

            showAlert(titulo, msg);
        }


        if (params.get("sucesso") == "") {
            let titulo = "Exclusão efetuada";
            let msg = "Agenda excluida com sucesso";

            showAlert(titulo, msg);
        }
    }

    if (params.has("google")) {

        if (params.get("google") == "conectado") {
            let titulo = "Conta conectada";
            let msg = "Sua conta google foi conectada com sucesso";

            showAlert(titulo, msg);
        }
    }

    if (params.has("msg")) {

        if (params.get("msg") == "sessao_expirada") {
            let titulo = "Você foi desconectado";
            let msg = "Sua sessão expirou, é necessário logar novamente";

            showAlert(titulo, msg);
        }
    }
</script>