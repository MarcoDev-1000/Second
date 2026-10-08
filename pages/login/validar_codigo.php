<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../../script/conexao.php";


if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $cod = trim($_POST['cod'] ?? '');
    $id_usuario = $_SESSION['id_usuario'];

    if (empty($cod)) {
        $msgErro = "Escreva o código enviado ao seu email";
    } else {

        $sql = "SELECT id_recuperacao, codigo_hash
                FROM recuperacao_senha
                WHERE id_usuario = ?
                AND utilizado = 0
                AND expira_em > NOW()
                ORDER BY id_recuperacao DESC
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $row = $result->fetch_assoc();
            if (password_verify($cod, $row['codigo_hash'])) {
                $sql_ed = "UPDATE recuperacao_senha
                           SET utilizado = 1
                           WHERE id_recuperacao = ?";
                $stmt_ed = $conn->prepare($sql_ed);
                $stmt_ed->bind_param("i", $row['id_recuperacao']);
                $stmt_ed->execute();
                $_SESSION['confirm_rec'] = true;
                header("Location: nova_senha.php");
                exit;
            } else {
                $msgErro = "O código está incorreto";
            }
        } else {
            $msgErro = "Código expirado ou inválido";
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
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleForm.css?v=<?php echo time() ?>">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <section>
        <img class="logo" src="../../img/logofirjan.ico" alt="Logo da firjan">
        <div>
            <h2>Digite o código</h2>
            <br>
            <p>para ajudar a proteger a sua conta, nós queremos confirmar se é realmente você que está tentando fazer login.</p>
        </div>
        <form action="" method="POST">
            <p>Acaba de ser enviado um código de verificação para <strong><?php echo htmlspecialchars($_SESSION['email'], ENT_QUOTES, "UTF-8") ?></strong></p>
            <br>
            <input type="number"
                id="cod"
                name="cod"
                maxlength="6"
                inputmode="numeric"
                placeholder="000000"
                required>
            <br>
            <?php if (isset($msgErro)) echo "<p class='msg_erro'><strong>$msgErro</strong></p>" ?><br>
            <div class="box_button">
                <a class="button" href="red_senha.php">Voltar</a>
                <button type="submit">Confirmar</button>
            </div>
        </form>
    </section>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>