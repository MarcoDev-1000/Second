(() => {
  const dialog = document.getElementById("dialog_sala_equip");

  if (!dialog) return;

  const lista = document.getElementById("lista_equipamentos_sala");
  const select = document.getElementById("id_equip_adicionar");
  const form = document.getElementById("form_adicionar_equipamento");
  const idSala = document.getElementById("id_sala_equip");
  const idSalaAdicionar = document.getElementById("id_sala_adicionar");
  const nomeSala = document.getElementById("nome_sala_equip");
  const mensagem = document.getElementById("mensagem_equipamentos_sala");

  let equipamentosAtuais = [];

  async function carregarEquipamentos() {
    lista.textContent = "Carregando equipamentos...";
    select.replaceChildren(new Option("Selecione um equipamento", ""));

    try {
      const resposta = await fetch(
        `../../script/buscar_equip_sala.php?id_sala=${encodeURIComponent(idSala.value)}`,
      );

      const dados = await resposta.json();

      if (!resposta.ok || !dados.sucesso) {
        throw new Error(dados.mensagem || "Erro ao carregar equipamentos.");
      }

      equipamentosAtuais = dados.relacionados;

      renderizarLista();
      renderizarDisponiveis(dados.disponiveis);
    } catch (erro) {
      lista.textContent = erro.message;
    }
  }

  function renderizarDisponiveis(equipamentos) {
    select.replaceChildren(new Option("Selecione um equipamento", ""));

    equipamentos.forEach((equipamento) => {
      const opcao = new Option(
        `${equipamento.nome_equip} (${equipamento.categ})`,
        equipamento.id_equip,
      );

      select.add(opcao);
    });

    select.disabled = equipamentos.length === 0;

    if (equipamentos.length === 0) {
      select.replaceChildren(new Option("Nenhum equipamento disponível", ""));
    }
  }

  function renderizarLista() {
    lista.replaceChildren();

    if (equipamentosAtuais.length === 0) {
      const vazio = document.createElement("p");
      vazio.textContent = "Esta sala ainda não possui equipamentos.";
      lista.appendChild(vazio);
      return;
    }

    equipamentosAtuais.forEach((equipamento) => {
      const item = document.createElement("div");
      item.className = "equipamento";
      item.dataset.id = equipamento.id_equip;

      const informacoes = document.createElement("div");

      const nome = document.createElement("strong");
      nome.textContent = equipamento.nome_equip;

      const categoria = document.createElement("p");
      categoria.textContent = `Categoria: ${equipamento.categ}`;

      const especificacoes = document.createElement("p");
      especificacoes.textContent = `Especificações: ${equipamento.espec || "Não informado"}`;

      const quantidade = document.createElement("p");
      quantidade.className = "quantidade_equipamento";
      quantidade.textContent = `Quantidade: ${equipamento.quantidade}`;

      informacoes.append(nome, categoria, especificacoes, quantidade);

      const acoes = document.createElement("div");
      acoes.className = "acoes";

      const editar = document.createElement("button");
      editar.type = "button";
      editar.className = "button action edit";
      editar.title = "Editar quantidade";
      editar.innerHTML = '<i class="fa-regular fa-pen-to-square"></i>';

      const remover = document.createElement("button");
      remover.type = "button";
      remover.className = "button action del";
      remover.title = "Remover equipamento";
      remover.innerHTML = '<i class="fa-regular fa-trash-can"></i>';

      acoes.append(editar, remover);
      item.append(informacoes, acoes);
      lista.appendChild(item);
    });
  }

  async function enviarAcao(dados) {
    const resposta = await fetch("../../script/gerenciar_equip_sala.php", {
      method: "POST",
      body: dados,
    });

    const resultado = await resposta.json();

    if (!resposta.ok || !resultado.sucesso) {
      throw new Error(
        resultado.mensagem || "Não foi possível realizar a operação.",
      );
    }

    mensagem.textContent = resultado.mensagem;
    await carregarEquipamentos();
  }

  // Abre o modal a partir do botão da sala.
  document.querySelectorAll(".btn_equipamentos").forEach((botao) => {
    botao.addEventListener("click", () => {
      idSala.value = botao.dataset.id;
      idSalaAdicionar.value = botao.dataset.id;
      nomeSala.textContent = `Gerenciando equipamentos: ${botao.dataset.nome}`;

      mensagem.textContent = "";
      dialog.showModal();

      carregarEquipamentos();
    });
  });

  // Adiciona equipamento.
  form.addEventListener("submit", async (evento) => {
    evento.preventDefault();

    const dados = new FormData(form);

    try {
      await enviarAcao(dados);
      form.reset();
      document.getElementById("quantidade_equip").value = 1;
    } catch (erro) {
      mensagem.textContent = erro.message;
    }
  });

  // Edita quantidade ou remove relacionamento.
  lista.addEventListener("click", async (evento) => {
    const item = evento.target.closest(".equipamento");
    if (!item) return;

    const idEquipamento = item.dataset.id;

    if (evento.target.closest(".edit")) {
      const equipamento = equipamentosAtuais.find(
        (item) => String(item.id_equip) === String(idEquipamento),
      );

      if (!equipamento) return;

      const informacoes = item.firstElementChild;
      const quantidade = informacoes.querySelector(".quantidade_equipamento");

      const input = document.createElement("input");
      input.type = "number";
      input.min = "1";
      input.value = equipamento.quantidade;
      input.className = "input_quantidade";

      const salvar = document.createElement("button");
      salvar.type = "button";
      salvar.className = "button verde salvar_quantidade";
      salvar.textContent = "Salvar";

      const cancelar = document.createElement("button");
      cancelar.type = "button";
      cancelar.className = "button vermelho cancelar_quantidade";
      cancelar.textContent = "Cancelar";

      quantidade.replaceChildren(input, salvar, cancelar);
      input.focus();
      return;
    }

    if (evento.target.closest(".cancelar_quantidade")) {
      renderizarLista();
      return;
    }

    if (evento.target.closest(".salvar_quantidade")) {
      const input = item.querySelector(".input_quantidade");
      const quantidade = Number(input.value);

      if (!Number.isInteger(quantidade) || quantidade < 1) {
        mensagem.textContent = "Informe uma quantidade válida.";
        return;
      }

      const dados = new FormData();
      dados.append("acao", "editar");
      dados.append("id_sala", idSala.value);
      dados.append("id_equip", idEquipamento);
      dados.append("quantidade", quantidade);
      dados.append("csrf_token", form.elements.csrf_token.value);

      try {
        await enviarAcao(dados);
      } catch (erro) {
        mensagem.textContent = erro.message;
      }

      return;
    }

    if (evento.target.closest(".del")) {
      if (!confirm("Deseja remover este equipamento desta sala?")) return;

      const dados = new FormData();
      dados.append("acao", "remover");
      dados.append("id_sala", idSala.value);
      dados.append("id_equip", idEquipamento);
      dados.append("csrf_token", form.elements.csrf_token.value);

      try {
        await enviarAcao(dados);
      } catch (erro) {
        mensagem.textContent = erro.message;
      }
    }
  });
})();
