document.getElementById("abrirMenu").addEventListener("click", function () {
  var nav = document.querySelector("nav");
  nav.classList.toggle("abrirNav");
});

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
