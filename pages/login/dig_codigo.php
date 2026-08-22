<?php

require_once __DIR__ . "/../../script/conexao.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/* require_once __DIR__ . "/../../script/envio_codigo.php" */

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $cod = trim($_POST['cod'] ?? '');

    if (empty($cod)) {
        $msgErro = "Escreva o código enviado ao seu email";
    } else {
        $sql = "SELECT codigo_hash FROM recuperacao_senha WHERE id_usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_SESSION['id_usuario']);
        $result = $stmt->execute();
        $row = $result->fetch_assoc();

        if (password_verify($cod, $row['codigo_hash'])) {
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de segurança - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css">
    <link rel="stylesheet" href="../../css/styleForm.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <section>
        <form action="" method="POST">
            <input type="number" name="cod" placeholder="XXXXXX" required>
            <?php if (isset($msgErro)) echo "<p class='msg_erro'><strong>$msgErro</strong></p>" ?>
        </form>
    </section>
</body>

</html>