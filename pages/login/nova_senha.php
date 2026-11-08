<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['confirm_rec'])) {
    header("Location: login.php");
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $senha = $_POST['senha'];

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id_usuario = ?");
    $stmt->bind_param("si", $senhaHash, $_SESSION['id_usuario']);

    if ($stmt->execute()) {
        unset($_SESSION["id_usuario"]);
        unset($_SESSION["nome"]);
        unset($_SESSION["email"]);
        session_destroy();
        header("Location: login.php?sucesso=senha_alterada");
        exit;
    } else {
        header("Location: login.php?erro=senha_nao_alterada");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova senha - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleForm.css?v=<?php echo time() ?>">
</head>

<body>
    <section aria-labelledby="titulo-pagina">
        <img class="logo" src="../../img/firjansenai.png" alt="Logo da Firjan Senai">
        <div>
            <h2 id="titulo-pagina">Nova senha</h2>
            <br>
            <p>Seu código foi verificado com sucesso! Agora, escolha uma nova senha para acessar sua conta</p>
        </div>
        <form action="" method="POST">
            <p>Redefinição de senha</p>
            <br>
            <div class="box_input">
                <i class="fa-solid fa-user-lock"></i>
                <input type="password" name="senha" placeholder="Digite sua nova senha" autocomplete="new-password" required>
            </div>
            <br>
            <small>Escolha uma senha segura e evite utilizar senhas que você já usa em outros serviços</small>
            <br>
            <br>
            <button type="submit">Salvar nova senha</button>
        </form>
    </section>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>