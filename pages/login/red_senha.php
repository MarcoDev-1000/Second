<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erroEmail = "Email inválido!";
    } else {
        $sql = "SELECT id_usuario, nome, email
         FROM usuarios
         WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['nome'] = $row['nome'];
            $_SESSION['email'] = $row['email'];

            require_once __DIR__ . "/../../script/envio_codigo.php";

            header("Location: validar_codigo.php");
            exit;
        } else {
            $erroEmail = "Email não encontrado";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir senha - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleForm.css?v=<?php echo time() ?>">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <section>
        <img class="logo" src="../../img/firjansenai.png" alt="Logo da Firjan Senai">
        <div>
            <h2>Redefinir senha</h2>
            <br>
            <p>Você esqueceu a sua senha? nós vamos ajuda-lo a ter acesso a sua conta novamente</p>
        </div>
        <form action="" method="post">
            <p>Digite o seu email cadastrado para receber um código</p>
            <br>
            <div class="box_input">
                <i class="fa-solid fa-at"></i>
                <input type="text" name="email" placeholder="seuemail@gmail.com" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, "UTF-8") ?>" required>
            </div>
            <?php if (isset($erroEmail)) echo "<p class='info'><strong>$erroEmail</strong></p>" ?>
            <br>
            <br>
            <div class="box_button">
                <a class="button" href="login.php">Voltar</a>
                <button type="submit">Enviar código</button>
            </div>
        </form>
    </section>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>