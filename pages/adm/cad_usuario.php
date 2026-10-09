<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

$editMode = false;
$editUser = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $prep = $conn->prepare("SELECT * FROM usuarios WHERE id_usuario = ? LIMIT 1");
    if ($prep) {
        $prep->bind_param('i', $id);
        $prep->execute();
        $res = $prep->get_result();
        if ($res && $res->num_rows > 0) {
            $editUser = $res->fetch_assoc();
            $editMode = true;
        }
        $prep->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_usuario = isset($_POST['id_usuario']) ? (int) $_POST['id_usuario'] : 0;
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $id_setor = isset($_POST["id_setor"]) ? (int) $_POST["id_setor"] : 0;
    $adm = isset($_POST["adm"]) ? (int) $_POST["adm"] : 0;
    $senha = isset($_POST["senha"]) ? trim($_POST["senha"]) : '';
    $status = isset($_POST["status"]) ? (int) $_POST["status"] : 1;


    $sqlCheck = "SELECT id_setor FROM setores WHERE id_setor = ?";
    $stmtCheck = $conn->prepare($sqlCheck);

    if ($stmtCheck) {
        $stmtCheck->bind_param("i", $id_setor);
        $stmtCheck->execute();

        $resultCheck = $stmtCheck->get_result();

        if (!$resultCheck || $resultCheck->num_rows === 0) {
            $msgErro = "Setor inválido";
        }

        $stmtCheck->close();
    } else {
        $msgErro = "Erro ao verificar o setor";
    }

    if (empty($nome) || empty($email) || ($id_usuario === 0 && empty($senha))) {
        $msgErro = "Campos obrigatórios não preenchidos";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msgErro_email = "Email inválido";
    } elseif ($id_usuario > 0) {
        // Update existing user. Password is optional — only update if provided.
        if ($senha !== '') {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome = ?, email = ?, id_setor = ?, adm_permissao = ?, senha = ?, status = ? WHERE id_usuario = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ssiisii", $nome, $email, $id_setor, $adm, $senhaHash, $status, $id_usuario);
            }
        } else {
            $sql = "UPDATE usuarios SET nome = ?, email = ?, id_setor = ?, adm_permissao = ?, status = ? WHERE id_usuario = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ssiiii", $nome, $email, $id_setor, $adm, $status, $id_usuario);
            }
        }
    } else {
        // Create new user
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome, email, id_setor, adm_permissao, senha, status) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssiisi", $nome, $email, $id_setor, $adm, $senhaHash, $status);
        }
    }

    if (isset($stmt) && $stmt && $stmt->execute()) {
        header("Location: cad_usuario.php?success=1");
    } else {
        $msgErro = "Erro ao " .
            ($id_usuario > 0 ? "salvar" : "cadastrar") .
            " o usuário";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuários - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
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
                    title="O seu nome não deve conter números e caracteres especiais" required
                    value="<?php echo $editMode ? htmlspecialchars($editUser['nome'], ENT_QUOTES) : ''; ?>">
                <label for="setor">Setor:</label>
                <select name="id_setor" id="setor" required>
                    <option value="">Selecione o setor</option>
                    <?php
                    $sql_set = "SELECT id_setor, nome_set FROM setores ORDER BY nome_set ASC";
                    $result_set = $conn->query($sql_set);

                    while ($row = $result_set->fetch_assoc()) {
                        $idSetor = (int) $row['id_setor'];
                        $nomeSetor = htmlspecialchars($row['nome_set'], ENT_QUOTES, 'UTF-8');

                        $selected = (
                            $editMode &&
                            (int) $editUser['setor'] === $idSetor
                        ) ? 'selected' : '';

                        echo "<option value='{$idSetor}' {$selected}>{$nomeSetor}</option>";
                    }
                    ?>
                </select>
                <label>Email:</label>
                <input type="email" name="email" required value="<?php echo $editMode ? htmlspecialchars($editUser['email'], ENT_QUOTES) : ''; ?>">
                <?php if (isset($msgErro_email)) echo "<p class='msg_erro'><strong>$msgErro_email</strong></p>" ?>
                <label>Admin:</label>
                <select name="adm">
                    <option value="1" <?php echo ($editMode && (int)$editUser['adm_permissao'] === 1) ? 'selected' : ''; ?>>Sim</option>
                    <option value="0" <?php echo ($editMode && (int)$editUser['adm_permissao'] === 0) ? 'selected' : ''; ?>>Não</option>
                </select>
                <label>Senha:</label>
                <input type="password" name="senha" minlength="8" pattern=".*[A-Za-z].*"
                    title="A senha deve conter pelo menos uma letra" <?php if (!$editMode) echo 'required'; ?>>
                <input type="hidden" name="status" value="<?php echo $editMode ? htmlspecialchars($editUser['status'], ENT_QUOTES) : '1'; ?>">
                <?php if ($editMode): ?>
                    <input type="hidden" name="id_usuario" value="<?php echo (int)$editUser['id_usuario']; ?>">
                <?php endif; ?>
                <?php if (isset($msgErro)) echo "<p class='msg_erro'><strong>$msgErro</strong></p>" ?>
                <?php if (isset($msgOk)) echo "<p class='msg_ok'><strong>$msgOk</strong></p>" ?>
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde"><?php echo $editMode ? 'Salvar' : 'Cadastrar'; ?></button>
                </div>
            </form>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>