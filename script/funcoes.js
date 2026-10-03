document.getElementById("abrirMenu").addEventListener("click", function () {
  var nav = document.querySelector("nav");
  nav.classList.toggle("abrirNav");
});

function showAlert(titulo, msg) {
  document.getElementById("alertTitulo").textContent = titulo;
  document.getElementById("alertMsg").textContent = msg;
  document.getElementById("customAlert").style.display = "flex";
}

function closeAlert() {
  document.getElementById("customAlert").style.display = "none";
  history.replaceState({}, document.title, window.location.pathname);
}
