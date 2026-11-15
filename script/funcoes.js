function showAlert(titulo, msg) {
  const titulos = document.getElementsByClassName("alertTitulo");
  const mensagens = document.getElementsByClassName("alertMsg");
  const alertas = document.getElementsByClassName("customAlert");

  for (const elemento of titulos) {
    elemento.textContent = titulo;
  }

  for (const elemento of mensagens) {
    elemento.textContent = msg;
  }

  for (const alerta of alertas) {
    alerta.style.display = "flex";
  }
}

function closeAlert() {
  const alertas = document.getElementsByClassName("customAlert");

  for (const alerta of alertas) {
    alerta.style.display = "none";
  }
  history.replaceState({}, document.title, window.location.pathname);
}
