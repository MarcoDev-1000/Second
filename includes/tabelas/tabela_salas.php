<?php

$pesquisa = trim($_GET['pesquisa'] ?? '');
$termo = "%{$pesquisa}%";

$sql = "SELECT id_sala AS id, nome_sala AS nome, numero, andar, capacidade, descricao, status_sala AS status
        FROM salas
        WHERE nome_sala LIKE ? OR CAST(numero AS CHAR) LIKE ? OR descricao LIKE ? OR andar LIKE ?
        ORDER BY andar ASC, numero ASC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log('Erro ao preparar consulta de gerenciamento: ' . $conn->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}

$stmt->bind_param("ssss", $termo, $termo, $termo, $termo);

if (!$stmt->execute()) {
    error_log('Erro ao consultar registros: ' . $stmt->error);
    http_response_code(500);
    exit('Não foi possível carregar os registros.');
}
$result = $stmt->get_result();

?>

<div class="gerenciar_titulo">
    <div>
        <h3>Salas</h3>
        <p>Registros cadastrados nesta categoria.</p>
    </div>
</div>

<form method="get" class="gerenciar_pesquisa">
    <input type="hidden" name="tipo" value="salas">
    <label class="barra_pesquisa">
        <button type="submit" class="btn_buscar" aria-label="Pesquisar">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <input type="search" name="pesquisa" placeholder="Nome, número, andar ou descrição" value="<?= e($pesquisa) ?>">
    </label>
</form>

<div class="table_responsiva">
    <table>
        <thead>
            <tr>
                <th scope="col">Sala</th>
                <th scope="col">Capacidade</th>
                <th scope="col">Descrição</th>
                <th scope="col">Andar</th>
                <th scope="col">Status</th>
                <th scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($registro = $result->fetch_assoc()): ?>
                    <?php

                    if ($registro['status'] === 'Ativo') {
                        $class_status = 'status verde';
                    } elseif ($registro['status'] === 'Inativo') {
                        $class_status = 'status vermelho';
                    } elseif ($registro['status'] === 'Manutenção') {
                        $class_status = 'status amarelo';
                    } else {
                        $class_status = 'status cinza';
                    }

                    ?>
                    <tr class="body_content">
                        <td><strong><?= e($registro['nome']) ?></strong><br><small>Número: <?= e($registro['numero']) ?></small></td>
                        <td><?= e($registro['capacidade']) ?></td>
                        <td><?= e($registro['descricao']) ?></td>
                        <td><?= e($registro['andar']) ?></td>
                        <td><span class="<?= $class_status ?>"><?= $registro['status'] ?></span></td>
                        <td class="acoes">
                            <button
                                type="button"
                                class="button action btn_equipamentos"
                                data-id="<?= (int)$registro['id'] ?>"
                                data-nome="<?= e($registro['nome']) ?> - <?= e($registro['numero']) ?>"
                                title="Gerenciar equipamentos da sala"
                                aria-label="Gerenciar equipamentos da sala">
                                <i class="fa-solid fa-computer"></i>
                            </button>
                            <a class="button action" href="imagens_sala.php?id=<?= (int)$registro['id'] ?>" aria-label="Gerenciar imagens da sala" title="Imagens da sala"><i class="fa-regular fa-images"></i></a>
                            <button type="button" class="button action edit btn_editar" aria-label="Editar registro"
                                data-id="<?= (int)$registro['id'] ?>" data-tipo="salas"
                                data-registro="<?= e(json_encode(['nome' => $registro['nome'], 'numero' => $registro['numero'], 'capacidade' => $registro['capacidade'], 'andar' => $registro['andar'], 'descricao' => $registro['descricao'], 'status' => $registro['status']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <a class="button action del" href="../../script/delete/excluir_sala.php?id=<?= (int)$registro['id'] ?>" aria-label="Excluir sala" onclick="return confirm('Deseja excluir esta sala?')">
                                <i class="fa-regular fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="sem_registros">
                        <i class="fa-regular fa-folder-open"></i>
                        <p>Nenhum registro encontrado.</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>