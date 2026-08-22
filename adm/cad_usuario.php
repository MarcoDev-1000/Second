<?php

require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $setor = $_POST["setor"];
    $adm = $_POST["adm"];
    $senha = trim($_POST["senha"]);
    $status = $_POST["status"];

    if (empty($nome) || empty($email) || empty($senha)) {
        die("Campos obrigatórios não preenchidos.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Email inválido.");
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, setor, adm_permissao, senha, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiisi", $nome, $email, $setor, $adm, $senhaHash, $status);

    if ($stmt->execute()) {
        echo "Cadastro realizado com sucesso";
    } else {
        echo "Erro ao cadastrar";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuários - Firjan</title>
    <link rel="stylesheet" href="../../css/union.css">
    <link rel="stylesheet" href="../../css/styleIndex.css">
    <?php include("../../includes/website_icon.php") ?>
    <style>
        form {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
    </style>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <h2>Cadastro de usuários</h2>

        <section>
            <h3>Dados pessoais</h3>
            <form action="" method="POST">
                <label>Nome completo:</label>
                <input type="text" name="nome" pattern="[A-Za-zÀ-ÿ\s]+"
                    title="O seu nome não deve conter números e caracteres especiais" required>
                <label>Setor:</label>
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
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>Admin:</label>
                <select name="adm">
                    <option value="1">Sim</option>
                    <option value="0">Não</option>
                </select>
                <label>Senha:</label>
                <input type="password" name="senha" minlength="8" pattern=".*[A-Za-z].*"
                    title="A senha deve conter pelo menos uma letra" required>
                <input type="hidden" name="status" value="1">
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde">Cadastrar</button>
                </div>
            </form>
        </section>
    </main>

</body>

</html>