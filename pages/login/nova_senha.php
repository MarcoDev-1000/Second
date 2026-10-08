<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../script/conexao.php";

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
        header("Location: login.php");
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
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleForm.css?v=<?php echo time() ?>">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <section>
        <form action="" method="POST">
            <label>Nova senha:</label>
            <input type="password" name="senha" required>
            <button type="submit">Salvar</button>
        </form>
    </section>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>