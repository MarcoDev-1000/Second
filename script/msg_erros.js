const params = new URLSearchParams(window.location.search);

const alertas = {
  erro: {
    email: {
      titulo: "Falha no envio do e-mail",
      msg: "Não foi possível enviar o e-mail.",
    },
    sala: {
      titulo: "Sala não encontrada",
      msg: "A sala selecionada não foi encontrada. Verifique a sala escolhida e tente novamente.",
    },
    titulo: {
      titulo: "Título obrigatório",
      msg: "Informe um título para o agendamento antes de continuar.",
    },
    titulo_longo: {
      titulo: "Título muito longo",
      msg: "O título informado é muito longo. Reduza o texto e tente novamente.",
    },
    descricao_longa: {
      titulo: "Descrição muito longa",
      msg: "A descrição informada excede o limite permitido. Reduza o texto e tente novamente.",
    },
    data_inicio: {
      titulo: "Data de início inválida",
      msg: "A data de início informada é inválida. Verifique a data e tente novamente.",
    },
    data_final: {
      titulo: "Data final inválida",
      msg: "A data de término informada é inválida. Verifique a data e tente novamente.",
    },
    hora_inicio: {
      titulo: "Horário de início inválido",
      msg: "O horário de início informado é inválido. Verifique o horário e tente novamente.",
    },
    hora_final: {
      titulo: "Horário de término inválido",
      msg: "O horário de término informado é inválido. Verifique o horário e tente novamente.",
    },
    data_horario: {
      titulo: "Data e horário incompatíveis",
      msg: "A data e o horário informados não são compatíveis. Verifique os dados e tente novamente.",
    },
    horario: {
      titulo: "Intervalo de horário inválido",
      msg: "O horário de término não pode ser anterior ao horário de início. Ajuste os horários e tente novamente.",
    },
    data_passada: {
      titulo: "Data indisponível",
      msg: "A data informada já passou. Escolha uma data futura para realizar o agendamento.",
    },
    duracao: {
      titulo: "Duração excedida",
      msg: "O agendamento não pode ultrapassar 24 horas de duração. Ajuste o período e tente novamente.",
    },
    google_nao_conectado: {
      titulo: "Conta Google não conectada",
      msg: "Conecte sua conta Google para continuar com o agendamento.",
    },
    sala_ocupada: {
      titulo: "Sala indisponível",
      msg: "Essa sala já possui um agendamento para o período selecionado. Escolha outro horário ou outra sala.",
    },
    local_fechado: {
      titulo: "Instituição fechada",
      msg: "A instituição está fechada neste horário. Tente agendar durante o horário de funcionamento.",
    },
    google_evento: {
      titulo: "Falha na integração com o Google",
      msg: "Não foi possível sincronizar o agendamento com o Google Calendar. Verifique sua conexão com a conta Google e tente novamente.",
    },
    agendamento: {
      titulo: "Falha no agendamento",
      msg: "Não foi possível realizar o agendamento. Verifique os dados informados e tente novamente.",
    },
    status_conta: {
      titulo: "Conta inativa",
      msg: "Sua conta está inativa no momento. Entre em contato com a administração para obter acesso ao sistema.",
    },
    cad: {
      titulo: "Falha no cadastro",
      msg: "Não foi possível concluir seu cadastro. Verifique os dados informados e tente novamente.",
    },
    dados_nao_alterados: {
      titulo: "Falha na alteração",
      msg: "Não foi possível alterar os seus dados. Verifique os dados e tente novamente.",
    },
    edit_bd: {
      titulo: "Falha ao salvar",
      msg: "Não foi possível salvar. Verifique se os dados já estão cadastrados.",
    },
    edit_save: {
      titulo: "Falha na alteração",
      msg: "Não foi possível salvar as alterações.",
    },
    camp_equip: {
      titulo: "Falha na alteração",
      msg: "Confira os campos do equipamento.",
    },
    camp_sala: {
      titulo: "Falha na alteração",
      msg: "Confira os campos da sala.",
    },
    camp_usuario: {
      titulo: "Falha na alteração",
      msg: "Confira os campos do usuário.",
    },
    camp_setor: {
      titulo: "Falha na alteração",
      msg: "Confira os campos do setor.",
    },
    id_erro: {
      titulo: "Falha no ID",
      msg: "Registro inválido.",
    },
    senha_nao_alterada: {
      titulo: "Falha na alteração",
      msg: "Não foi possível alterar sua senha. Verifique a senha digitada e tente novamente.",
    },
    senha_diferente: {
      titulo: "Falha na alteração",
      msg: "Sua senha nova tem que ser igual ao campo 'Confirmar nova senha'. Verifique-a e tente novamente.",
    },
    senha_igual: {
      titulo: "Falha na alteração",
      msg: "Sua senha não deve ser igual a sua senha antiga. Digite outra senha.",
    },
    senha_igual: {
      titulo: "Falha na alteração",
      msg: "A senha atual não é igual a senha já possuida. Verifique a senha e tente novamente.",
    },
    campo_vazio: {
      titulo: "Falha no cadastro",
      msg: "Campos obrigatórios não foram preenchidos. Preencha todos os campos e tente novamente.",
    },
    num_erro: {
      titulo: "Falha no cadastro",
      msg: "Alguns campos devem ser números inteiros válidos. Preencha todos os campos corretamente e tente novamente.",
    },
    num_valor: {
      titulo: "Falha no cadastro",
      msg: "Informe quantidades maiores que zero. Digite os campos com valores corretos e tente novamente.",
    },
    rept_set: {
      titulo: "Falha no cadastro",
      msg: "Esse equipamento já está cadastrado. Digite outro setor",
    },
    rept_mail: {
      titulo: "Falha no cadastro",
      msg: "Esse email já está cadastrado. Digite outro email",
    },
    valid_mail: {
      titulo: "Falha no cadastro",
      msg: "Email Inválido. Preencha o campo do email corretamente e tente novamente",
    },
    valid_setor: {
      titulo: "Falha no cadastro",
      msg: "Setor Inválido. Preencha o campo do setor corretamente e tente novamente",
    },
    texto_longo: {
      titulo: "Falha no cadastro",
      msg: "Nome muito longo, reduza o texto e tente novamente",
    },
  },

  sucesso: {
    agenda_criada: {
      titulo: "Agendamento realizado",
      msg: "Seu agendamento foi realizado com sucesso.",
    },
    agenda_excluida: {
      titulo: "Agendamento excluído",
      msg: "O agendamento foi excluído com sucesso.",
    },
    cad: {
      titulo: "Cadastro concluído",
      msg: "Seu cadastro foi realizado com sucesso.",
    },
    dados_alterados: {
      titulo: "Dados alterados",
      msg: "Seus dados foram alterados com sucesso.",
    },
    edit: {
      titulo: "Dados salvos",
      msg: "Alterações salvas com sucesso.",
    },
    senha_alterada: {
      titulo: "Senha alterada",
      msg: "Sua senha foi alterada com sucesso.",
    },
    excluir_user: {
      titulo: "Exclusão efetuada",
      msg: "Usuário excluido com sucesso.",
    },
    excluir_setor: {
      titulo: "Exclusão efetuada",
      msg: "Setor excluido com sucesso.",
    },
    excluir_sala: {
      titulo: "Exclusão efetuada",
      msg: "Sala excluida com sucesso.",
    },
    excluir_equip: {
      titulo: "Exclusão efetuada",
      msg: "Equipamento excluido com sucesso.",
    },
  },

  google: {
    conectado: {
      titulo: "Conta Google conectada",
      msg: "Sua conta Google foi conectada com sucesso.",
    },
    desconectado: {
      titulo: "Conta Google desconectada",
      msg: "Sua conta Google foi desconectada com sucesso.",
    },
  },

  msg: {
    sessao_expirada: {
      titulo: "Sessão expirada",
      msg: "Sua sessão expirou. Entre novamente para continuar utilizando o sistema.",
    },
  },
};

function exibirAlerta(tipo) {
  const codigo = params.get(tipo);
  const alerta = alertas[tipo]?.[codigo];

  if (alerta) {
    showAlert(alerta.titulo, alerta.msg);
  }
}

["erro", "sucesso", "google", "msg"].forEach(exibirAlerta);
