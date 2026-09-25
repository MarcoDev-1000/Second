<?php

/* 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login/login.php");
    exit;
}
if ($_SESSION['adm_permissao'] != 1) {
    header("Location: ../user/index.php");
    exit;
    }
*/
require_once __DIR__ . "/../../script/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $pesquisa = $_GET['pesquisa'] ?? '';

    $termo = "%" . $pesquisa . "%";

    $sql_busca = "SELECT u.id_usuario,
                         u.nome,
                         s.nome_set,
                         u.email,
                         u.status
                  FROM usuarios u
                  INNER JOIN setores s
                      ON u.setor = s.id_setor
                  WHERE u.nome LIKE ?
                     OR s.nome_set LIKE ?
                     OR u.email LIKE ?";

    $stmt = $conn->prepare($sql_busca);
    $stmt->bind_param("sss", $termo, $termo, $termo);
    $stmt->execute();
    $result = $stmt->get_result();
} else {

    $sql = "SELECT u.id_usuario,
               u.nome,
               s.nome_set,
               u.email,
               u.status
        FROM usuarios u
        INNER JOIN setores s
        ON u.setor = s.id_setor";

    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - Firjan</title>
    <link rel="stylesheet" href="/PurpleChairSenai/css/union.css">
    <link rel="stylesheet" href="/PurpleChairSenai/css/styleIndex.css">
    <link rel="stylesheet" href="/PurpleChairSenai/css/pag_usuarioadm.css">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <section>
            <form action="" method="get">
                <div class="barra_pesquisa">
                    <button class="pesquisa" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    <input style="border: none;" type="text" name="pesquisa" placeholder="Nome, Email ou Setor">
                </div>
            </form>
            <table>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        echo "<tr>
                         <th scope='col'>Nome</th>
                         <th scope='col'>Setor</th>
                         <th scope='col'>Status</th>
                         <th scope='col'>Ações</th>
                     </tr>";
                        while ($row = $result->fetch_assoc()) {

                            if ((int)$row['status'] == 1) {
                                $row['status'] = "Ativo";
                            } else {
                                $row['status'] = "Inativo";
                            }

                            echo "<tr>
                             <td>" . $row['nome'] . "<br>" . $row['email'] . "</td>
                             <td>" . $row['nome_set'] . "</td>
                             <td>" . $row['status'] . "</td>
                             <td>
                                    <a class='button' href='cad_usuario.php?id=" . $row['id_usuario'] . "'>Editar</a>
                                    <a class='button' href='/PurpleChairSenai/script/excluir_usuario.php?id=" . $row['id_usuario'] . "' onclick=\"return confirm('Deseja excluir este usuário?')\">Excluir</a>
                             </td>
                         </tr>";
                        }
                    } else {
                        echo "<p>Nenhuma conta foi encontrada</p>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

</body>

</html>