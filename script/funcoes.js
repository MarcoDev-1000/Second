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

document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.getElementById("perfilToggle");
  const menu = document.getElementById("perfilMenu");

  if (!toggle || !menu) return;

  function fecharMenu() {
    menu.hidden = true;
    toggle.setAttribute("aria-expanded", "false");
  }

  toggle.addEventListener("click", function () {
    const vaiAbrir = menu.hidden;

    menu.hidden = !vaiAbrir;
    toggle.setAttribute("aria-expanded", String(vaiAbrir));
  });

  document.addEventListener("click", function (event) {
    if (!toggle.contains(event.target) && !menu.contains(event.target)) {
      fecharMenu();
    }
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      fecharMenu();
      toggle.focus();
    }
  });
});
