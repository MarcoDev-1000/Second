<?php

$pesquisa = trim($_GET['pesquisa'] ?? '');
$termo = "%{$pesquisa}%";

$sql = "SELECT id_equip AS id, nome_equip AS nome, categ AS categoria, espec AS especificacoes, status_equip AS status
        FROM equipamentos
        WHERE nome_equip LIKE ? OR categ LIKE ? OR espec LIKE ?
        ORDER BY nome_equip ASC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log('Erro ao preparar consulta de gerenciamento: ' . $conn->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}

$stmt->bind_param("sss", $termo, $termo, $termo);

if (!$stmt->execute()) {
    error_log('Erro ao consultar registros: ' . $stmt->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}
$result = $stmt->get_result();
?>

<div class="gerenciar_titulo">
    <div>
        <h3>Equipamentos</h3>
        <p>Registros cadastrados nesta categoria.</p>
    </div>
</div>

<form method="get" class="gerenciar_pesquisa">
    <input type="hidden" name="tipo" value="equipamentos">
    <label class="barra_pesquisa">
        <button type="submit" class="btn_buscar" aria-label="Pesquisar">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <input type="search" name="pesquisa" placeholder="Nome, categoria ou especificações" value="<?= e($pesquisa) ?>">
    </label>
</form>

<div class="table_responsiva">
    <table>
        <thead>
            <tr>
                <th scope="col">Equipamento</th>
                <th scope="col">Categoria</th>
                <th scope="col">Status</th>
                <th scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($registro = $result->fetch_assoc()): ?>
                    <tr class="body_content">
                        <td><strong><?= e($registro['nome']) ?></strong><br><small><?= e($registro['especificacoes']) ?></small></td>
                        <td><?= e($registro['categoria']) ?></td>
                        <td><span class="status <?= (int)$registro['status'] === 1 ? 'verde' : 'vermelho' ?>"><?= (int)$registro['status'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
                        <td class="acoes">

                            <button type="button" class="button action edit btn_editar" aria-label="Editar registro"
                                data-id="<?= (int)$registro['id'] ?>" data-tipo="equipamentos"
                                data-registro="<?= e(json_encode(['nome' => $registro['nome'], 'categoria' => $registro['categoria'], 'especificacoes' => $registro['especificacoes'], 'status' => $registro['status']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <a class="button action del" href="../../script/delete/excluir_equipamento.php?id=<?= (int)$registro['id'] ?>" aria-label="Excluir equipamento" onclick="return confirm('Deseja excluir este equipamento?')">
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