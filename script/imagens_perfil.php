<?php

/**
 * Funções de apoio para as imagens de perfil dos usuários.
 * Os arquivos ficam em /uploads/perfil e o banco guarda
 * o caminho relativo à raiz do site.
 */

const IMG_PERFIL_DIR = 'uploads/perfil';
const IMG_PERFIL_MAX_BYTES = 3 * 1024 * 1024; // 3 MB

function img_perfil_dir(): string
{
    return dirname(__DIR__) . '/' . IMG_PERFIL_DIR;
}

/**
 * Monta a URL da imagem a partir da página que a exibe.
 */
function img_perfil_url(?string $caminho, string $prefixo = '../../'): string
{
    if (empty($caminho)) {
        return $prefixo . 'img/avatar.webp';
    }

    return $prefixo . IMG_PERFIL_DIR . '/' . rawurlencode(basename($caminho));
}

/**
 * Salva ou substitui a foto de perfil do usuário.
 * Retorna ['sucesso' => bool, 'mensagem' => string].
 */
function img_perfil_salvar(mysqli $conn, int $id_usuario, array $arquivo): array
{
    if (!isset($arquivo['error']) || is_array($arquivo['error'])) {
        return ['sucesso' => false, 'mensagem' => 'Envio de arquivo inválido.'];
    }

    if ($arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return ['sucesso' => false, 'mensagem' => 'Selecione uma imagem.'];
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        return ['sucesso' => false, 'mensagem' => 'Falha ao enviar a imagem.'];
    }

    if ($arquivo['size'] > IMG_PERFIL_MAX_BYTES) {
        return ['sucesso' => false, 'mensagem' => 'A imagem deve ter no máximo 3 MB.'];
    }

    $tmp = $arquivo['tmp_name'];

    $permitidos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);

    if (!isset($permitidos[$mime]) || getimagesize($tmp) === false) {
        return ['sucesso' => false, 'mensagem' => 'Use apenas imagens JPG, PNG ou WEBP.'];
    }

    $dir = img_perfil_dir();

    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return ['sucesso' => false, 'mensagem' => 'Não foi possível criar a pasta de imagens.'];
    }

    // Busca a foto anterior para removê-la após a substituição.
    $stmt = $conn->prepare('SELECT foto_perfil FROM usuarios WHERE id_usuario = ?');
    $stmt->bind_param('i', $id_usuario);
    $stmt->execute();
    $stmt->bind_result($foto_antiga);

    if (!$stmt->fetch()) {
        $stmt->close();
        return ['sucesso' => false, 'mensagem' => 'Usuário não encontrado.'];
    }

    $stmt->close();

    // Nome aleatório para evitar colisões e exposição do nome original.
    $nome_arquivo = bin2hex(random_bytes(16)) . '.' . $permitidos[$mime];

    if (!move_uploaded_file($tmp, $dir . '/' . $nome_arquivo)) {
        return ['sucesso' => false, 'mensagem' => 'Não foi possível salvar a imagem.'];
    }

    $caminho = IMG_PERFIL_DIR . '/' . $nome_arquivo;

    $stmt = $conn->prepare('UPDATE usuarios SET foto_perfil = ? WHERE id_usuario = ?');
    $stmt->bind_param('si', $caminho, $id_usuario);

    if (!$stmt->execute()) {
        $stmt->close();
        @unlink($dir . '/' . $nome_arquivo);

        return ['sucesso' => false, 'mensagem' => 'Erro ao atualizar a foto no banco.'];
    }

    $stmt->close();

    // Só apaga a foto antiga depois que o banco foi atualizado.
    if (!empty($foto_antiga)) {
        img_perfil_apagar_arquivo($foto_antiga);
    }

    $_SESSION['foto_perfil'] = $caminho;
    return ['sucesso' => true, 'mensagem' => 'Foto de perfil atualizada com sucesso!'];
}

/**
 * Apaga o arquivo físico de uma foto.
 */
function img_perfil_apagar_arquivo(string $caminho): void
{
    $arquivo = img_perfil_dir() . '/' . basename($caminho);

    if (is_file($arquivo)) {
        @unlink($arquivo);
    }
}

/**
 * Remove a foto do usuário e volta ao avatar padrão.
 */
function img_perfil_remover(mysqli $conn, int $id_usuario): array
{
    $stmt = $conn->prepare('SELECT foto_perfil FROM usuarios WHERE id_usuario = ?');
    $stmt->bind_param('i', $id_usuario);
    $stmt->execute();
    $stmt->bind_result($foto);

    if (!$stmt->fetch()) {
        $stmt->close();
        return ['sucesso' => false, 'mensagem' => 'Usuário não encontrado.'];
    }

    $stmt->close();

    $stmt = $conn->prepare('UPDATE usuarios SET foto_perfil = NULL WHERE id_usuario = ?');
    $stmt->bind_param('i', $id_usuario);

    if (!$stmt->execute()) {
        $stmt->close();
        return ['sucesso' => false, 'mensagem' => 'Não foi possível remover a foto.'];
    }

    $stmt->close();

    if (!empty($foto)) {
        img_perfil_apagar_arquivo($foto);
    }

    $_SESSION['foto_perfil'] = null;
    return ['sucesso' => true, 'mensagem' => 'Foto de perfil removida com sucesso!'];
}
