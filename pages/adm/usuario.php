<?php

require_once __DIR__ . "/../../script/verifica_login.php";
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
                      ON u.id_setor = s.id_setor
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
    <link rel="stylesheet" href="../../css/union.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/pag_usuarioadm.css?v=<?php echo time() ?>">
    <?php include("../../includes/website_icon.php") ?>
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <h2>Usuários</h2>
        <section>
            <form action="" method="get">
                <div class="barra_pesquisa">
                    <button class="pesquisa" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    <input type="text" name="pesquisa" placeholder="Nome, Email ou Setor">
                </div>
            </form>
            
            <div>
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
                            while ($usuarios = $result->fetch_assoc()) {

                                if ((int)$usuarios['status'] == 1) {
                                    $class_status = "status verde";
                                    $usuarios['status'] = "Ativo";
                                } else {
                                    $class_status = "status vermelho";
                                    $usuarios['status'] = "Inativo";
                                }

                                echo "<tr class='body_content'>
                             <td><h3>" . $usuarios['nome'] . "</h3><small>" . $usuarios['email'] . "</small></td>
                             <td>" . $usuarios['nome_set'] . "</td>
                             <td><span class='status " . $class_status . "'>" . $usuarios['status'] . "</span></td>
                             <td>
                                    <a class='button action edit' href='cad_usuario.php?id=" . $usuarios['id_usuario'] . "'><i class='fa-regular fa-pen-to-square'></i></a>
                                    <a class='button action del' href='../../script/excluir_usuario.php?id=" . $usuarios['id_usuario'] . "' onclick=\"return confirm('Deseja excluir este usuário?')\"><i class='fa-regular fa-trash-can'></i></a>
                             </td>
                         </tr>";
                            }
                        } else {
                            echo "<p>Nenhuma conta foi encontrada</p>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div>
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
                            while ($usuarios = $result->fetch_assoc()) {

                                if ((int)$usuarios['status'] == 1) {
                                    $class_status = "status verde";
                                    $usuarios['status'] = "Ativo";
                                } else {
                                    $class_status = "status vermelho";
                                    $usuarios['status'] = "Inativo";
                                }

                                echo "<tr class='body_content'>
                             <td><h3>" . $usuarios['nome'] . "</h3><small>" . $usuarios['email'] . "</small></td>
                             <td>" . $usuarios['nome_set'] . "</td>
                             <td><span class='status " . $class_status . "'>" . $usuarios['status'] . "</span></td>
                             <td>
                                    <a class='button action edit' href='cad_usuario.php?id=" . $usuarios['id_usuario'] . "'><i class='fa-regular fa-pen-to-square'></i></a>
                                    <a class='button action del' href='../../script/excluir_usuario.php?id=" . $usuarios['id_usuario'] . "' onclick=\"return confirm('Deseja excluir este usuário?')\"><i class='fa-regular fa-trash-can'></i></a>
                             </td>
                         </tr>";
                            }
                        } else {
                            echo "<p>Nenhuma conta foi encontrada</p>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div>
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
                            while ($usuarios = $result->fetch_assoc()) {

                                if ((int)$usuarios['status'] == 1) {
                                    $class_status = "status verde";
                                    $usuarios['status'] = "Ativo";
                                } else {
                                    $class_status = "status vermelho";
                                    $usuarios['status'] = "Inativo";
                                }

                                echo "<tr class='body_content'>
                             <td><h3>" . $usuarios['nome'] . "</h3><small>" . $usuarios['email'] . "</small></td>
                             <td>" . $usuarios['nome_set'] . "</td>
                             <td><span class='status " . $class_status . "'>" . $usuarios['status'] . "</span></td>
                             <td>
                                    <a class='button action edit' href='cad_usuario.php?id=" . $usuarios['id_usuario'] . "'><i class='fa-regular fa-pen-to-square'></i></a>
                                    <a class='button action del' href='../../script/excluir_usuario.php?id=" . $usuarios['id_usuario'] . "' onclick=\"return confirm('Deseja excluir este usuário?')\"><i class='fa-regular fa-trash-can'></i></a>
                             </td>
                         </tr>";
                            }
                        } else {
                            echo "<p>Nenhuma conta foi encontrada</p>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div>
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
                            while ($usuarios = $result->fetch_assoc()) {

                                if ((int)$usuarios['status'] == 1) {
                                    $class_status = "status verde";
                                    $usuarios['status'] = "Ativo";
                                } else {
                                    $class_status = "status vermelho";
                                    $usuarios['status'] = "Inativo";
                                }

                                echo "<tr class='body_content'>
                             <td><h3>" . $usuarios['nome'] . "</h3><small>" . $usuarios['email'] . "</small></td>
                             <td>" . $usuarios['nome_set'] . "</td>
                             <td><span class='status " . $class_status . "'>" . $usuarios['status'] . "</span></td>
                             <td>
                                    <a class='button action edit' href='cad_usuario.php?id=" . $usuarios['id_usuario'] . "'><i class='fa-regular fa-pen-to-square'></i></a>
                                    <a class='button action del' href='../../script/excluir_usuario.php?id=" . $usuarios['id_usuario'] . "' onclick=\"return confirm('Deseja excluir este usuário?')\"><i class='fa-regular fa-trash-can'></i></a>
                             </td>
                         </tr>";
                            }
                        } else {
                            echo "<p>Nenhuma conta foi encontrada</p>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>