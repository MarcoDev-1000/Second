<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT u.id_usuario, u.nome, u.senha, u.adm_permissao, s.nome_set FROM usuarios u
            inner join setores s on u.id_setor = s.id_setor
            WHERE u.email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($senha, $row['senha'])) {
            if ((int)$row['adm_permissao'] === 1) {
                $_SESSION['id_usuario'] = $row['id_usuario'] ?? null;
                $_SESSION['nome'] = $row['nome'] ?? "Visitante";
                $_SESSION['adm_permissao'] = $row['adm_permissao'];
                $_SESSION['nome_set'] = $row['nome_set'] ?? "Não informado";
                header("Location: ../adm/index.php");
                exit;
            } else {
                $_SESSION['id_usuario'] = $row['id_usuario'] ?? null;
                $_SESSION['nome'] = $row['nome'] ?? "Visitante";
                $_SESSION['adm_permissao'] = $row['adm_permissao'];
                $_SESSION['nome_set'] = $row['nome_set'] ?? "Não informado";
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
    <link rel="stylesheet" href="../../css/union.css">
    <link rel="stylesheet" href="../../css/styleForm.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <section>
        <img class="logo" src="../../img/firjansenai.png" alt="Logo da Firjan Senai">
        <form action="" method="post">
            <h2>Login do usuário</h2>
            <br>
            <div class="box_input">
                <i class="fa-solid fa-at"></i>
                <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, "UTF-8") ?>" required>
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
    <?php include("../../includes/mensagem.php") ?>
    <script src="../../script/funcoes.js"></script>
    <script>
        const params = new URLSearchParams(window.location.search);
        if (params.has("erro")) {
            if (params.get("erro") == "email") {
                let titulo = "Erro ao enviar email";
                let msg = "Não foi possível enviar o email para o destinatário";

                showAlert(titulo, msg);
            }
        }
    </script>
</body>

</html>