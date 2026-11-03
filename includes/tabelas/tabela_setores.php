<?php

$pesquisa = trim($_GET['pesquisa'] ?? '');
$termo = "%{$pesquisa}%";

$sql = "SELECT id_setor AS id, nome_set AS nome, status_set AS status
        FROM setores
        WHERE nome_set LIKE ?
        ORDER BY nome_set";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log('Erro ao preparar consulta de gerenciamento: ' . $conn->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}

$stmt->bind_param("s", $termo);

if (!$stmt->execute()) {
    error_log('Erro ao consultar registros: ' . $stmt->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}
$result = $stmt->get_result();
?>

<div class="gerenciar_titulo">
    <div>
        <h3>Setores</h3>
        <p>Registros cadastrados nesta categoria.</p>
    </div>
</div>

<form method="get" class="gerenciar_pesquisa">
    <input type="hidden" name="tipo" value="setores">
    <label class="barra_pesquisa">
        <button type="submit" class="btn_buscar" aria-label="Pesquisar">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <input type="search" name="pesquisa" placeholder="Pesquisar setor" value="<?= e($pesquisa) ?>">
    </label>
</form>

<div class="table_responsiva">
    <table>
        <thead>
            <tr>
                <th scope="col">Setor</th>
                <th scope="col">Status</th>
                <th scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($registro = $result->fetch_assoc()): ?>
                    <tr class="body_content">
                        <td><strong><?= e($registro['nome']) ?></strong></td>
                        <td><span class="status <?= (int)$registro['status'] === 1 ? 'verde' : 'vermelho' ?>"><?= (int)$registro['status'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
                        <td class="acoes">

                            <button type="button" class="button action edit btn_editar" aria-label="Editar registro"
                                data-id="<?= (int)$registro['id'] ?>" data-tipo="setores"
                                data-registro="<?= e(json_encode(['nome' => $registro['nome'], 'status' => $registro['status']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <a class="button action del" href="../../script/delete/excluir_setor.php?id=<?= (int)$registro['id'] ?>" aria-label="Excluir setor" onclick="return confirm('Deseja excluir este setor?')">
                                <i class="fa-regular fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="sem_registros">
                        <i class="fa-regular fa-folder-open"></i>
                        <p>Nenhum registro encontrado.</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>