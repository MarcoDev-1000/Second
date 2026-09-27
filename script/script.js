function showAlert(titulo, msg) {
    document.getElementById('alertTitulo').textContent = title;
    document.getElementById('alertMsg').textContent = message;
    document.getElementById('customAlert').style.display = 'flex';
}

function closeAlert() {
    document.getElementById('customAlert').style.display = 'none';
}