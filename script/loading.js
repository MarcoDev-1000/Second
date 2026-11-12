const loadingGlobal = document.getElementById("loading_global");
const loadingMensagem = document.getElementById("loading_mensagem");

let operacoesLoading = 0;

function mostrarLoading(mensagem = "Carregando...") {
  operacoesLoading++;

  loadingMensagem.textContent = mensagem;
  loadingGlobal.hidden = false;
}

function esconderLoading() {
  if (operacoesLoading > 0) {
    operacoesLoading--;
  }

  if (operacoesLoading === 0) {
    loadingGlobal.hidden = true;
  }
}

async function executarComLoading(funcao, mensagem = "Carregando...") {
  mostrarLoading(mensagem);

  try {
    return await funcao();
  } finally {
    esconderLoading();
  }
}
