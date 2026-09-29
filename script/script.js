function getParamFromURL(nome) {
  try {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get(nome);
  } catch (error) {
    console.error("Erro ao ler parâmetro da URL:", error);
    return null;
  }
}

function showAlert(titulo, msg) {
  document.getElementById("alertTitulo").textContent = title;
  document.getElementById("alertMsg").textContent = message;
  document.getElementById("customAlert").style.display = "flex";
}

function closeAlert() {
  document.getElementById("customAlert").style.display = "none";
}
