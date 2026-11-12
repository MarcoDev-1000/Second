<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT id_usuario, nome, senha, adm_permissao, trocar_senha FROM usuarios
            WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($senha, $row['senha'])) {

            if ((int)$row['trocar_senha'] === 1) {
                $_SESSION['trocar_senha'] = true;
                $_SESSION["id_usuario"] = (int)$row['id_usuario'];

                header("Location: alterar_senha.php");
                exit;
            }

            $_SESSION['id_usuario'] = (int)$row['id_usuario'] ?? null;
            $_SESSION['adm_permissao'] = (int)$row['adm_permissao'];

            if ((int)$row['adm_permissao'] === 1) {
                header("Location: ../adm/index.php");
                exit;
            } else {
                header("Location: ../user/index.php");
                exit;
            }
        } else {
            $erroSenha = "Sua senha está incorreta";
        }
    } else {
        $erroUsuario = "O usuário não foi encontrado";
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleForm.css?v=<?php echo time() ?>">
</head>

<body>
    <section>
        <img class="logo" src="../../img/firjansenai.png" alt="Logo da Firjan Senai">
        <form id="form_login" action="" method="POST" data-loading>
            <h2>Login do usuário</h2>
            <br>
            <div class="box_input">
                <i class="fa-solid fa-at"></i>
                <input type="email" name="email" autocomplete="email" placeholder="Email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <?php if (isset($erroUsuario)) echo "<p class='info'><strong>$erroUsuario</strong></p>" ?>
            <br>
            <div class="box_input">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="senha" placeholder="Senha" minlength="8" required>
            </div>
            <?php if (isset($erroSenha)) echo "<p class='info'><strong>$erroSenha</strong></p>" ?>
            <br>
            <p style="text-align: center;">Esqueceu sua senha?<a href="red_senha.php">redefini-la</a></p>
            <br>
            <br>
            <button type="submit">Entrar</button>
        </form>
    </section>
    <?php include("../../includes/loading.php") ?>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
    <script>
        document.querySelectorAll("form[data-loading]").forEach(function(formulario) {

            formulario.addEventListener("submit", function() {
                mostrarLoading("Processando informações...");
            });

        });
    </script>
</body>

</html>