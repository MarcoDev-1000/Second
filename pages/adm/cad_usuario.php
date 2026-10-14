<?php

require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";

$adm = 0;
$id_setor = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]) ?? '';
    $email = trim($_POST["email"]) ?? '';
    $id_setor = filter_input(INPUT_POST, trim($_POST["id_setor"]) ?? 0, FILTER_VALIDATE_INT);
    $adm = filter_input(INPUT_POST, trim($_POST["adm"]) ?? 0, FILTER_VALIDATE_INT);
    $senha = trim($_POST["senha"]) ?? '';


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
        $stmtCheckEmail->execute();

        $resultCheckEmail = $stmtCheckEmail->get_result();
        $e = $resultCheckEmail->fetch_assoc();

        if ($email == $e['email']) {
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
    $sql = "INSERT INTO usuarios (nome, email, id_setor, adm_permissao, senha)
            VALUES(?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssiis", $nome, $email, $id_setor, $adm, $senhaHash);
    }

    if (isset($stmt) && $stmt && $stmt->execute()) {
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
        <section class="gerenciar_header">
            <div>
                <h2>Cadastro de usuários</h2>
                <p>Cadastre novos usuários e consulte os registros existentes no sistema.</p>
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
                            $sql_set = "SELECT id_setor, nome_set FROM setores ORDER BY nome_set ASC";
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
                            autocomplete="new-password"
                            required>
                    </div>

                    <input type="hidden" name="status">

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

        <section class="gerenciar_conteudo">

            <div class="gerenciar_titulo">
                <h3>Usuários cadastrados</h3>
                <p>Consulte os usuários registrados no sistema.</p>
            </div>

            <div class="tabela_responsiva">

                <table>
                    <thead>
                        <tr>
                            <th scope="col">Nome</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $sql_list_usu = "
                            SELECT nome, email, status
                            FROM usuarios
                            ORDER BY nome ASC
                        ";

                        $result = $conn->query($sql_list_usu);

                        if ($result && $result->num_rows > 0):

                            while ($u = $result->fetch_assoc()):
                        ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($u['nome'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?php if ((int) $u['status'] === 1): ?>
                                            <span class="status verde">Ativo</span>
                                        <?php else: ?>
                                            <span class="status vermelho">Inativo</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php
                            endwhile;

                        else:
                            ?>
                            <tr>
                                <td colspan="3" class="sem_registros">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>Nenhum usuário cadastrado.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>

        </section>

    </main>

    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>

</body>

</html>