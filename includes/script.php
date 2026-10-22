<script src="../../script/funcoes.js"></script>
<script>
    const params = new URLSearchParams(window.location.search);

    const alertas = {
        erro: {
            email: {
                titulo: "Erro ao enviar email",
                msg: "Não foi possível enviar o email para o destinatário"
            },
            sala: {
                titulo: "Erro ao agendar",
                msg: "A sala digitada não existe"
            },
            titulo: {
                titulo: "Erro ao agendar",
                msg: "O título não pode ficar vazio"
            },
            titulo_longo: {
                titulo: "Erro ao agendar",
                msg: "O título não pode ser longo demais"
            },
            descricao_longa: {
                titulo: "Erro ao agendar",
                msg: "A descrição não pode ser muito longa"
            },
            data_inicio: {
                titulo: "Erro ao agendar",
                msg: "Data de início inválida"
            },
            data_final: {
                titulo: "Erro ao agendar",
                msg: "Data final inválida"
            },
            hora_inicio: {
                titulo: "Erro ao agendar",
                msg: "Horário de início inválido"
            },
            hora_final: {
                titulo: "Erro ao agendar",
                msg: "Horário final inválido"
            },
            data_horario: {
                titulo: "Erro ao agendar",
                msg: "A data e o horário não correspondem"
            },
            horario: {
                titulo: "Erro ao agendar",
                msg: "O horário final não pode ser anterior ao horário inicial"
            },
            data_passada: {
                titulo: "Erro ao agendar",
                msg: "A data informada já passou"
            },
            duracao: {
                titulo: "Erro ao agendar",
                msg: "O evento não pode ter mais de 24 horas de duração"
            },
            google_nao_conectado: {
                titulo: "Não foi possível agendar",
                msg: "É necessário sincronizar sua conta Google para realizar o agendamento"
            },
            sala_ocupada: {
                titulo: "Erro ao agendar",
                msg: "Essa sala já está reservada"
            },
            google_evento: {
                titulo: "Erro ao agendar",
                msg: "Não foi possível criar, salvar ou vincular eventos no Google"
            },
            agendamento: {
                titulo: "Erro ao agendar",
                msg: "Não foi possível realizar o agendamento"
            },
            status_conta: {
                titulo: "Erro ao entrar",
                msg: "Sua conta está inativa no momento e o acesso ao sistema não é permitido"
            },
            cad: {
                titulo: "Erro ao cadastrar",
                msg: "Não foi possível realizar o cadastro"
            }
        },

        sucesso: {
            agenda_criada: {
                titulo: "Agendamento concluído",
                msg: "Agenda criada com sucesso"
            },
            agenda_excluida: {
                titulo: "Exclusão efetuada",
                msg: "Agenda excluída com sucesso"
            },
            cad: {
                titulo: "Cadastro realizado",
                msg: "Cadastro feito com sucesso!"
            }
        },

        google: {
            conectado: {
                titulo: "Conta conectada",
                msg: "Sua conta Google foi conectada com sucesso"
            },
            desconectado: {
                titulo: "Conta desconectada",
                msg: "Sua conta Google foi desconectada com sucesso"
            }
        },

        msg: {
            sessao_expirada: {
                titulo: "Você foi desconectado",
                msg: "Sua sessão expirou. É necessário entrar novamente"
            }
        }
    };

    function exibirAlerta(tipo) {
        const codigo = params.get(tipo);
        const alerta = alertas[tipo]?.[codigo];

        if (alerta) {
            showAlert(alerta.titulo, alerta.msg);
        }
    }

    ["erro", "sucesso", "google", "msg"].forEach(exibirAlerta);
</script>