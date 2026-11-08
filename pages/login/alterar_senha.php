<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['id_usuario']) ||
    !isset($_SESSION['trocar_senha']) ||
    $_SESSION['trocar_senha'] !== true
) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idUsuario = (int)$_SESSION["id_usuario"];
    $senha = $_POST["senha"] ?? "";
    $confirmarSenha = $_POST["confirmar_senha"] ?? "";
    $trocar_senha = 0;

    if (empty($senha) || empty($confirmarSenha)) {
        $erro = "Preencha todos os campos.";
    } elseif (strlen($senha) < 8) {
        $erro = "A senha deve ter pelo menos 8 caracteres.";
    } elseif ($senha !== $confirmarSenha) {
        $erro = "As senhas não coincidem.";
    } else {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios
                SET senha = ?, trocar_senha = ?
                WHERE id_usuario = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $senhaHash, $trocar_senha, $idUsuario);

        if ($stmt->execute()) {
            unset($_SESSION["trocar_senha"]);
            unset($_SESSION["id_usuario"]);
            header("Location: login.php?sucesso=senha_alterada");
            exit;
        } else {
            $erro = "Não foi possível atualizar a senha. Tente novamente.";
        }
        $stmt->close();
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
            <p>
                Para continuar, escolha uma nova senha para acessar sua conta.
            </p>
        </div>

        <form action="" method="POST">
            <p>Alteração de senha</p>
            <br>
            <div class="box_input">
                <i class="fa-solid fa-user-lock"></i>
                <input
                    type="password"
                    name="senha"
                    placeholder="Digite sua nova senha"
                    autocomplete="new-password"
                    minlength="8"
                    required>
            </div>
            <br>
            <div class="box_input">
                <i class="fa-solid fa-lock"></i>
                <input
                    type="password"
                    name="confirmar_senha"
                    placeholder="Confirme sua nova senha"
                    autocomplete="new-password"
                    minlength="8"
                    required>
            </div>
            <br>
            <small>
                Escolha uma senha segura com pelo menos 8 caracteres.
                Evite utilizar senhas que você já usa em outros serviços.
            </small>
            <br>
            <?php if (!empty($erro)): ?>
                <p class="msg_erro">
                    <strong>
                        <?= e($erro) ?>
                    </strong>
                </p>
            <?php endif; ?>
            <br>
            <button type="submit">Salvar nova senha</button>
        </form>
    </section>

    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>