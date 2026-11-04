const botoesInfoSala = document.querySelectorAll(".btn_info_sala");
const modalInfoSala = document.getElementById("modal_info_sala");

botoesInfoSala.forEach(function (sala) {
  sala.addEventListener("click", function () {
    document.getElementById("info_nome_sala").textContent = sala.dataset.nome;

    const status = sala.dataset.status;

    document.getElementById("info_status_sala").textContent =
      status == "1" ? "Ativo" : "Inativo";

    document.getElementById("label_status_sala").className =
      status == "1" ? "status verde" : "status vermelho";

    document.getElementById("info_numero_sala").textContent =
      sala.dataset.numero || "Não informado";

    document.getElementById("info_andar_sala").textContent =
      sala.dataset.andar + "º andar";

    document.getElementById("info_capacidade_sala").textContent =
      sala.dataset.capacidade + " pessoas";

    document.getElementById("info_descricao_sala").textContent =
      sala.dataset.descricao || "Sem descrição";

    // Equipamentos da sala
    const containerEquipamentos = document.getElementById(
      "info_equipamentos_sala",
    );

    containerEquipamentos.replaceChildren();

    let equipamentos = [];

    try {
      equipamentos = JSON.parse(sala.dataset.equipamentos || "[]");
    } catch (erro) {
      console.error("Erro ao carregar equipamentos:", erro);
    }

    if (equipamentos.length === 0) {
      containerEquipamentos.textContent = "Nenhum equipamento cadastrado.";
    } else {
      equipamentos.forEach(function (equipamento) {
        const item = document.createElement("p");

        item.textContent = `${equipamento.nome} — ${equipamento.quantidade} unidade(s)`;

        containerEquipamentos.appendChild(item);
      });
    }

    modalInfoSala.showModal();
  });
});
