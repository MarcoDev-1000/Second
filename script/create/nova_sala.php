<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once __DIR__ . "/../conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        $nome_sala = trim($_POST['nome_sala'] ?? '');
        $num = (int)trim($_POST['num'] ?? '');
        $andar = (int)trim($_POST['andar'] ?? '');
        $cap = (int)trim($_POST['cap'] ?? '');
        $descr = trim($_POST['descr']) ?? 'Sem descrição';
        $equipamentos = $_POST['equipamentos'] ?? [];

        if (
            $nome_sala === '' ||
            $num === '' ||
            $andar === '' ||
            $cap === ''
        ) {
            header("Location: ../../pages/adm/cad_sala.php?erro=campo_vazio");
            exit;
        }

        if (
            !ctype_digit($num) ||
            !ctype_digit($andar) ||
            !ctype_digit($cap)
        ) {
            header("Location: ../../pages/adm/cad_sala.php?erro=num_erro");
            exit;
        }

        if (
            $num < 1 ||
            $andar < 1 ||
            $cap < 1
        ) {
            header("Location: ../../pages/adm/cad_sala.php?erro=num_valor");
            exit;
        }
        $listaValidada = [];
        $idsUsados = [];

        foreach ($equipamentos as $item) {

            $idEquip = filter_var(
                $item['id_equip'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantidade = filter_var(
                $item['quantidade'] ?? null,
                FILTER_VALIDATE_INT
            );
            if ($idEquip === 0 || $idEquip === false || $idEquip === null) {
                continue;
            }

            if (
                $idEquip < 1 ||
                $quantidade === false ||
                $quantidade === null ||
                $quantidade < 1
            ) {
                header("Location: ../../pages/adm/cad_sala.php?erro=num_valor");
                exit;
            }

            if (isset($idsUsados[$idEquip])) {
                $msgErro = "Você selecionou o mesmo equipamento mais de uma vez.";
                break;
            }

            $idsUsados[$idEquip] = true;

            $listaValidada[] = [
                'id_equip' => $idEquip,
                'quantidade' => $quantidade
            ];
        }

        $conn->begin_transaction();

        $sqlSala = "INSERT INTO salas
                    (nome_sala, numero, andar, capacidade, descricao)
                    VALUES (?, ?, ?, ?, ?)";

        $stmtSala = $conn->prepare($sqlSala);

        if (!$stmtSala) {
            throw new Exception("Erro ao preparar o cadastro da sala.");
        }

        $numero = (int)$num;
        $nivel = (int)$andar;
        $capacidade = (int)$cap;

        $stmtSala->bind_param(
            "siiis",
            $nome_sala,
            $numero,
            $nivel,
            $capacidade,
            $descr
        );

        if (!$stmtSala->execute()) {
            throw new Exception("Não foi possível cadastrar a sala.");
        }

        $id_nova_sala = $conn->insert_id;
        $stmtSala->close();

        $sqlEquip = "INSERT INTO sala_equipamentos
                    (id_sala, id_equip, quantidade)
                    VALUES (?, ?, ?)";

        $stmtEquip = $conn->prepare($sqlEquip);

        if (!$stmtEquip) {
            throw new Exception("Erro ao preparar os equipamentos.");
        }

        foreach ($listaValidada as $item) {

            $idEquip = $item['id_equip'];
            $quantidade = $item['quantidade'];

            $stmtEquip->bind_param(
                "iii",
                $id_nova_sala,
                $idEquip,
                $quantidade
            );

            if (!$stmtEquip->execute()) {
                throw new Exception("Erro ao associar um equipamento à sala.");
            }
        }

        $stmtEquip->close();
        $conn->commit();

        $img = img_sala_salvar(
            $conn,
            $id_nova_sala,
            $_FILES['imagens'] ?? []
        );

        if (!empty($img['erros'])) {
            $_SESSION['img_sala_msg'] = [
                'ok' => $img['salvas'],
                'erros' => $img['erros']
            ];

            header("Location: imagens_sala.php?id=" . $id_nova_sala);
            exit;
        }
        header("Location: ../../pages/adm/cad_sala.php?sucesso=cad");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Erro ao cadastrar sala: " . $e->getMessage() .
            " Codigo do erro: " . $e->getCode() .
            ". Erro no arquivo: " . $e->getFile() .
            ". Erro na linha: " . $e->getLine());
        header("Location: ../../pages/adm/cad_sala.php?erro=cad");
        exit;
    } catch (Throwable $e) {
        $conn->rollback();

        error_log("Aviso de erro: " . $e->getMessage());
        header("Location: ../../pages/adm/cad_sala.php?erro=cad");
        exit;
    }
}
