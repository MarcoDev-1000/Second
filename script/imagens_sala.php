<?php
/*
 * Funções de apoio para as imagens das salas (tabela sala_imagens).
 * Os arquivos ficam em /uploads/salas e o banco guarda o caminho relativo
 * à raiz do site (ex.: uploads/salas/a1b2c3.jpg).
 */

const IMG_SALA_DIR        = 'uploads/salas';
const IMG_SALA_MAX_BYTES  = 3 * 1024 * 1024; // 3 MB por imagem
const IMG_SALA_MAX_SALA   = 8;               // máximo de imagens por sala

function img_sala_dir(): string
{
    return dirname(__DIR__) . '/' . IMG_SALA_DIR;
}

/** Monta a URL da imagem a partir da página que a exibe (ex.: '../../'). */
function img_sala_url(string $caminho, string $prefixo = '../../'): string
{
    return $prefixo . IMG_SALA_DIR . '/' . rawurlencode(basename($caminho));
}

/**
 * Salva as imagens enviadas em <input type="file" name="imagens[]" multiple>.
 * Retorna ['salvas' => int, 'erros' => string[]].
 */
function img_sala_salvar(mysqli $conn, int $id_sala, array $arquivos): array
{
    $resultado = ['salvas' => 0, 'erros' => []];

    if (empty($arquivos['name']) || !is_array($arquivos['name'])) {
        return $resultado;
    }

    $dir = img_sala_dir();
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        $resultado['erros'][] = 'Não foi possível criar a pasta de imagens.';
        return $resultado;
    }

    // Quantas imagens a sala já tem e qual a próxima ordem
    $stmt = $conn->prepare('SELECT COUNT(*), COALESCE(MAX(ordem), -1) FROM sala_imagens WHERE id_sala = ?');
    $stmt->bind_param('i', $id_sala);
    $stmt->execute();
    $stmt->bind_result($total, $maior_ordem);
    $stmt->fetch();
    $stmt->close();

    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $ins = $conn->prepare('INSERT INTO sala_imagens (id_sala, caminho, ordem) VALUES (?, ?, ?)');

    foreach ($arquivos['name'] as $i => $nome_original) {
        $erro = $arquivos['error'][$i];
        $tmp  = $arquivos['tmp_name'][$i];
        $nome = htmlspecialchars((string) $nome_original, ENT_QUOTES, 'UTF-8');

        if ($erro === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($total >= IMG_SALA_MAX_SALA) {
            $resultado['erros'][] = "Limite de " . IMG_SALA_MAX_SALA . " imagens por sala atingido ($nome ignorada).";
            continue;
        }
        if ($erro !== UPLOAD_ERR_OK) {
            $resultado['erros'][] = "$nome: falha no envio.";
            continue;
        }
        if ($arquivos['size'][$i] > IMG_SALA_MAX_BYTES) {
            $resultado['erros'][] = "$nome: maior que 3 MB.";
            continue;
        }

        $mime = $finfo->file($tmp);
        if (!isset($permitidos[$mime]) || @getimagesize($tmp) === false) {
            $resultado['erros'][] = "$nome: use apenas JPG, PNG ou WEBP.";
            continue;
        }

        $arquivo = bin2hex(random_bytes(12)) . '.' . $permitidos[$mime];
        if (!move_uploaded_file($tmp, $dir . '/' . $arquivo)) {
            $resultado['erros'][] = "$nome: não foi possível salvar o arquivo.";
            continue;
        }

        $caminho = IMG_SALA_DIR . '/' . $arquivo;
        $maior_ordem++;
        $ins->bind_param('isi', $id_sala, $caminho, $maior_ordem);
        if ($ins->execute()) {
            $total++;
            $resultado['salvas']++;
        } else {
            @unlink($dir . '/' . $arquivo);
            $resultado['erros'][] = "$nome: erro ao gravar no banco.";
        }
    }

    $ins->close();
    return $resultado;
}

/** Apaga o arquivo físico de uma imagem (sem tocar no banco). */
function img_sala_apagar_arquivo(string $caminho): void
{
    $arquivo = img_sala_dir() . '/' . basename($caminho);
    if (is_file($arquivo)) {
        @unlink($arquivo);
    }
}

/** Apaga os arquivos de todas as imagens de uma sala (o banco cai por ON DELETE CASCADE). */
function img_sala_apagar_da_sala(mysqli $conn, int $id_sala): void
{
    $stmt = $conn->prepare('SELECT caminho FROM sala_imagens WHERE id_sala = ?');
    $stmt->bind_param('i', $id_sala);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($linha = $res->fetch_assoc()) {
        img_sala_apagar_arquivo($linha['caminho']);
    }
    $stmt->close();
}
