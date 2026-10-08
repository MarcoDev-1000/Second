<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../script/conexao.php";

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $setor = $_POST['setor'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmar_senha'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $data_nasc = $_POST['data_nasc'] ?? '';

    if (empty($nome) || empty($email) || empty($senha) || empty($tel) || empty($data_nasc)) {
        $erro = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Digite um e-mail válido.";
    } elseif (strlen($senha) < 8) {
        $erro = "A senha deve ter pelo menos 8 caracteres.";
    } elseif ($senha !== $confirmarSenha) {
        $erro = "As senhas não coincidem.";
    } else {
        $sql_check = "SELECT id_usuario FROM usuarios WHERE email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, setor, email, senha, adm_permissao, status) VALUES (?, ?, ?, ?, 0, 1)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $nome, $setor, $email, $senhaHash);

            if ($stmt->execute()) {
                $_SESSION['id_usuario'] = $stmt->insert_id;
                $_SESSION['adm_permissao'] = 0;

                header("Location: ../user/index.php");
                exit;
            } else {
                $erro = "Erro ao cadastrar usuário. Tente novamente.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleForm.css?v=<?php echo time() ?>">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <section>
        <img src="../../img/firjansenai.png" alt="Logo da Firjan Senai">
        <form action="" method="post">
            <h2>Criar conta</h2>
            <br>

            <input type="text" name="nome" placeholder="Nome completo" required>
            <br>

            <input list="sel_set" name="setor" placeholder="Selecione o setor" required>
            <datalist id="sel_set">
                <?php
                $sql_set = "SELECT id_setor, nome_set FROM setores ORDER BY nome_set ASC";
                $result_set = $conn->query($sql_set);
                while ($row = $result_set->fetch_assoc()) {
                    echo "<option value='{$row['id_setor']}'>{$row['nome_set']}</option>";
                }
                ?>
            </datalist>
            <br>

            <input type="email" name="email" placeholder="Email" required>
            <br>

            <input type="password" name="senha" placeholder="Senha" minlength="8" required>
            <br>

            <input type="password" name="confirmar_senha" placeholder="Confirmar senha" minlength="8" required>
            <br>

            <input type="tel" name="tel" placeholder="Telefone">
            <br>

            <input type="text" name="data_nasc" placeholder="Data de nascimento">
            <br>

            <?php if (!empty($erro)) echo "<p class='msg_erro'><strong>$erro</strong></p>"; ?>
            <?php if (!empty($sucesso)) echo "<p class='msg_ok'><strong>$sucesso</strong></p>"; ?>

            <br>
            <button type="submit">Cadastrar</button>

            <p>Já tem conta? <a href="login.php">Faça login</a></p>
        </form>
    </section>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>