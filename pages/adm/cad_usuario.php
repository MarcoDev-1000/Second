<?php

require_once __DIR__ . "/../../script/verifica_adm.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/mail/cadastro_usuario_novo.php";

$adm = 0;
$id_setor = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]) ?? '';
    $email = trim($_POST["email"]) ?? '';
    $id_setor = trim($_POST["id_setor"]) ?? 0;
    $adm = trim($_POST["adm"]) ?? 0;
    $senha = trim($_POST["senha"]) ?? '';
    $trocar_senha = 1;
    $via_email = (int)$_POST['enviar_email'] ?? 0;

    $sqlCheckSet = "SELECT id_setor FROM setores WHERE id_setor = ?";
    $stmtCheckSet = $conn->prepare($sqlCheckSet);

    if ($stmtCheckSet) {
        $stmtCheckSet->bind_param("i", $id_setor);
        $stmtCheckSet->execute();

        $resultCheck = $stmtCheckSet->get_result();

        if (!$resultCheck || $resultCheck->num_rows === 0) {
            $msgErro = "Setor inválido";
        }

        $stmtCheckSet->close();
    } else {
        $msgErro = "Erro ao verificar o setor";
    }

    $sqlCheckEmail = "SELECT email FROM usuarios WHERE email = ?";
    $stmtCheckEmail = $conn->prepare($sqlCheckEmail);

    if ($stmtCheckEmail) {
        $stmtCheckEmail->bind_param("s", $email);
        $resultCheckEmail = $stmtCheckEmail->execute();

        if (!$resultCheckEmail) {
            $msgErro_email = "Um usuário já possui esse email";
        }

        $stmtCheckEmail->close();
    } else {
        $msgErro = "Erro ao verificar o setor";
    }

    if (empty($nome) || empty($email) || (empty($senha))) {
        $msgErro = "Campos obrigatórios não preenchidos";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msgErro_email = "Email inválido";
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios
        (nome, email, id_setor, adm_permissao ,senha, trocar_senha)
        VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssiisi", $nome, $email, $id_setor, $adm, $senhaHash, $trocar_senha);
    }

    if (isset($stmt) && $stmt && $stmt->execute()) {
        if ((int)$via_email == 1) {
            $enviado = enviarAvisoNovoUsuario($email, $nome, $senha);
        }
        header("Location: cad_usuario.php?sucesso=cad");
        exit;
    } else {
        $msgErro = "Erro ao cadastrar o usuário";
        header("Location: cad_usuario.php?erro=cad");
        exit;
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
    <link rel="stylesheet" href="../../css/pag_cad.css?v=<?php echo time() ?>">
</head>

<body>

    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>

    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Cadastro de usuários</h2>
                <p>Cadastre novos usuários no sistema.</p>
            </div>
        </section>
        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Dados do usuário</h3>
                <p>Preencha as informações necessárias para realizar o cadastro.</p>
            </div>

            <form action="" method="POST">
                <section>
                    <h3>Dados pessoais</h3>
                    <div>
                        <label for="nome">Nome do usuário:</label>
                        <input
                            type="text"
                            name="nome"
                            id="nome"
                            placeholder="Digite o nome completo"
                            pattern="[A-Za-zÀ-ÿ\s]+"
                            title="O seu nome não deve conter números e caracteres especiais"
                            autocomplete="name"
                            value="<?= htmlspecialchars($nome ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>

                    <div>
                        <label for="email">E-mail:</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="exemplo@empresa.com"
                            autocomplete="email"
                            value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>

                    <?php if (isset($msgErro_email)): ?>
                        <p class="msg_erro">
                            <strong><?= htmlspecialchars($msgErro_email, ENT_QUOTES, 'UTF-8') ?></strong>
                        </p>
                    <?php endif; ?>

                    <div>
                        <label for="setor">Setor:</label>

                        <select name="id_setor" id="setor" required>
                            <option value="">Selecione o setor</option>

                            <?php
                            $sql_set = "SELECT id_setor, nome_set FROM setores WHERE status_set <> 0 ORDER BY nome_set ASC";
                            $result_set = $conn->query($sql_set);

                            while ($row = $result_set->fetch_assoc()) {
                                $idSetor = (int) $row['id_setor'];
                                $nomeSetor = htmlspecialchars($row['nome_set'], ENT_QUOTES, 'UTF-8');
                                if (isset($id_setor) || $id_setor == $idSetor) {
                                    $select = 'selected';
                                } else {
                                    $select = '';
                                }

                                echo "<option value='{$idSetor}'>{$nomeSetor}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </section>

                <section>
                    <h3>Permissões e acesso</h3>

                    <div>
                        <label for="adm">Administrador:</label>
                        <select name="adm" id="adm" required>
                            <option value="0" <?= $adm == 0 ? 'selected' : '' ?>>Não</option>
                            <option value="1" <?= $adm == 1 ? 'selected' : '' ?>>Sim</option>
                        </select>
                    </div>

                    <div>
                        <label for="senha">Senha:</label>
                        <input
                            type="password"
                            name="senha"
                            id="senha"
                            placeholder="Crie uma senha"
                            minlength="8"
                            pattern=".*[A-Za-z].*"
                            title="A senha deve conter pelo menos uma letra"
                            required>
                    </div>

                    <input type="hidden" name="status">

                </section>

                <section>
                    <label for="enviar_email">Você deseja que o usuário a ser cadastrado seja informado via email sobre o seu cadastro?</label>
                    <select name="enviar_email" id="enviar_email">
                        <option value="1">Sim</option>
                        <option value="0">Não</option>
                    </select>
                </section>

                <?php if (isset($msgErro)): ?>
                    <p class="msg_erro">
                        <strong><?= htmlspecialchars($msgErro, ENT_QUOTES, 'UTF-8') ?></strong>
                    </p>
                <?php endif; ?>

                <?php if (isset($msgOk)): ?>
                    <p class="msg_ok">
                        <strong><?= htmlspecialchars($msgOk, ENT_QUOTES, 'UTF-8') ?></strong>
                    </p>
                <?php endif; ?>
                <div class="box_button">
                    <a class="button vermelho" href="index.php">Voltar</a>
                    <button type="submit" class="verde">Cadastrar usuário</button>
                </div>
            </form>
        </section>
    </main>

    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>

</body>

</html>