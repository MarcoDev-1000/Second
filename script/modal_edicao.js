(() => {
  const nomes = {
    usuarios: "usuário",
    setores: "setor",
    salas: "sala",
    equipamentos: "equipamento",
  };

  document.querySelectorAll(".btn_editar").forEach((botao) => {
    botao.addEventListener("click", () => {
      let registro;

      try {
        registro = JSON.parse(botao.dataset.registro);
      } catch (erro) {
        alert("Não foi possível carregar os dados deste registro.");
        return;
      }

      const tipo = botao.dataset.tipo;
      const dialog = document.getElementById(`dialog_${tipo}`);
      const form = document.getElementById(`form_${tipo}`);

      if (!dialog || !form || !registro) return;

      form.querySelector('[name="id"]').value = botao.dataset.id;

      Object.entries(registro).forEach(([campo, valor]) => {
        const input = form.elements.namedItem(campo);
        if (input) input.value = valor ?? "";
      });

      const titulo = dialog.querySelector("h2");
      if (titulo) titulo.textContent = `Editar ${nomes[tipo] || "registro"}`;

      dialog.showModal();
    });
  });

  document.querySelectorAll("[data-fechar-modal]").forEach((botao) => {
    botao.addEventListener("click", () => {
      const tipo = botao.dataset.fecharModal;
      document.getElementById(`dialog_${tipo}`)?.close();
    });
  });

  document.querySelectorAll("dialog.dialog_editar").forEach((dialog) => {
    dialog.addEventListener("click", (evento) => {
      if (evento.target === dialog) dialog.close();
    });
  });
})();
