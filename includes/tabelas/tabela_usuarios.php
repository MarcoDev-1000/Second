<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = $_SESSION["id_usuario"];

$pesquisa = trim($_GET['pesquisa'] ?? '');
$termo = "%{$pesquisa}%";

$sql = "SELECT
            u.id_usuario AS id,
            u.nome AS nome,
            u.email AS detalhe,
            u.id_setor,
            u.tel,
            u.adm_permissao,
            s.nome_set AS setor,
            u.status AS status
        FROM usuarios u
        INNER JOIN setores s ON u.id_setor = s.id_setor
        WHERE
            (
              u.nome LIKE ?
              OR u.email LIKE ?
              OR s.nome_set LIKE ?
            )
        AND u.id_usuario <> ?
        ORDER BY u.nome;";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log('Erro ao preparar consulta de gerenciamento: ' . $conn->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}

$stmt->bind_param("sssi", $termo, $termo, $termo, $id);

if (!$stmt->execute()) {
    error_log('Erro ao consultar registros: ' . $stmt->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}
$result = $stmt->get_result();
?>

<div class="gerenciar_titulo">
    <div>
        <h3>Usuários</h3>
        <p>Registros cadastrados nesta categoria.</p>
    </div>
</div>

<form method="get" class="gerenciar_pesquisa">
    <input type="hidden" name="tipo" value="usuarios">
    <label class="barra_pesquisa">
        <button type="submit" class="btn_buscar" aria-label="Pesquisar">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <input type="search" name="pesquisa" placeholder="Nome, e-mail ou setor" value="<?= e($pesquisa) ?>">
    </label>
</form>

<div class="table_responsiva">
    <table>
        <thead>
            <tr>
                <th scope="col">Usuário</th>
                <th scope="col">Setor</th>
                <th scope="col">Status</th>
                <th scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($registro = $result->fetch_assoc()): ?>
                    <tr class="body_content">
                        <td><strong><?= e($registro['nome']) ?></strong><br><small><?= e($registro['detalhe']) ?></small></td>
                        <td><?= e($registro['setor']) ?></td>
                        <td><span class="status <?= (int)$registro['status'] === 1 ? 'verde' : 'vermelho' ?>"><?= (int)$registro['status'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
                        <td class="acoes">

                            <button type="button" class="button action edit btn_editar" aria-label="Editar registro"
                                data-id="<?= (int)$registro['id'] ?>" data-tipo="usuarios"
                                data-registro="<?= e(json_encode(['nome' => $registro['nome'], 'email' => $registro['detalhe'], 'tel' => $registro['tel'], 'id_setor' => $registro['id_setor'], 'adm_permissao' => $registro['adm_permissao'], 'status' => $registro['status']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <a class="button action del" href="../../script/delete/excluir_usuario.php?id=<?= (int)$registro['id'] ?>" aria-label="Excluir usuario" onclick="return confirm('Deseja excluir este usuário?')">
                                <i class="fa-regular fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="sem_registros">
                        <i class="fa-regular fa-folder-open"></i>
                        <p>Nenhum registro encontrado.</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>