<?php
require_once __DIR__ . "/../../script/verifica_login.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/imagens_sala.php";

$id_sala = (int) ($_GET['id'] ?? $_POST['id_sala'] ?? 0);

$stmt = $conn->prepare("SELECT id_sala, nome_sala, numero FROM salas WHERE id_sala = ?");
$stmt->bind_param('i', $id_sala);
$stmt->execute();
$sala = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$sala) {
    header("Location: registros.php?tipo=salas");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'enviar') {
        $r = img_sala_salvar($conn, $id_sala, $_FILES['imagens'] ?? []);
        $_SESSION['img_sala_msg'] = [
            'ok'    => $r['salvas'],
            'erros' => $r['erros'],
        ];
    }

    if ($acao === 'excluir') {
        $id_img = (int) ($_POST['id_imagem'] ?? 0);

        $stmt = $conn->prepare("SELECT caminho FROM sala_imagens WHERE id = ? AND id_sala = ?");
        $stmt->bind_param('ii', $id_img, $id_sala);
        $stmt->execute();
        $img = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($img) {
            $stmt = $conn->prepare("DELETE FROM sala_imagens WHERE id = ? AND id_sala = ?");
            $stmt->bind_param('ii', $id_img, $id_sala);
            $stmt->execute();
            $stmt->close();
            img_sala_apagar_arquivo($img['caminho']);
            $_SESSION['img_sala_msg'] = ['ok' => 0, 'erros' => [], 'removida' => true];
        }
    }

    if ($acao === 'mover') {
        // Troca a ordem da imagem com a vizinha (direcao = -1 sobe, 1 desce)
        $id_img  = (int) ($_POST['id_imagem'] ?? 0);
        $direcao = ($_POST['direcao'] ?? '') === 'sobe' ? -1 : 1;

        $res = $conn->query("SELECT id, ordem FROM sala_imagens WHERE id_sala = {$id_sala} ORDER BY ordem, id");
        $lista = $res->fetch_all(MYSQLI_ASSOC);
        foreach ($lista as $pos => $linha) {
            if ((int) $linha['id'] === $id_img && isset($lista[$pos + $direcao])) {
                $outra = $lista[$pos + $direcao];
                $conn->begin_transaction();
                $up = $conn->prepare("UPDATE sala_imagens SET ordem = ? WHERE id = ?");
                $o1 = (int) $outra['ordem'];
                $o2 = (int) $linha['ordem'];
                // se as ordens forem iguais, usa a posição na lista para desempatar
                if ($o1 === $o2) {
                    $o1 = $pos + $direcao;
                    $o2 = $pos;
                }
                $i1 = (int) $linha['id'];
                $i2 = (int) $outra['id'];
                $up->bind_param('ii', $o1, $i1);
                $up->execute();
                $up->bind_param('ii', $o2, $i2);
                $up->execute();
                $up->close();
                $conn->commit();
                break;
            }
        }
    }

    header("Location: imagens_sala.php?id={$id_sala}");
    exit;
}

$msg = $_SESSION['img_sala_msg'] ?? null;
unset($_SESSION['img_sala_msg']);

$stmt = $conn->prepare("SELECT id, caminho FROM sala_imagens WHERE id_sala = ? ORDER BY ordem, id");
$stmt->bind_param('i', $id_sala);
$stmt->execute();
$imagens = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imagens da sala - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/pag_cad.css?v=<?php echo time() ?>">
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>
    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Imagens da sala</h2>
                <p>
                    <?= htmlspecialchars($sala['nome_sala'], ENT_QUOTES, 'UTF-8') ?>
                    (nº <?= (int) $sala['numero'] ?>)
                </p>
            </div>
        </section>

        <section class="gerenciar_conteudo">
            <div class="gerenciar_titulo">
                <h3>Enviar novas imagens</h3>
                <p>JPG, PNG ou WEBP, até 3 MB cada, no máximo <?= IMG_SALA_MAX_SALA ?> por sala.</p>
            </div>

            <?php if ($msg): ?>
                <?php if (!empty($msg['ok'])): ?>
                    <p class="msg_ok"><strong><?= (int) $msg['ok'] ?> imagem(ns) enviada(s) com sucesso.</strong></p>
                <?php endif; ?>
                <?php if (!empty($msg['removida'])): ?>
                    <p class="msg_ok"><strong>Imagem removida.</strong></p>
                <?php endif; ?>
                <?php foreach ($msg['erros'] as $erro): ?>
                    <p class="msg_erro"><strong><?= $erro ?></strong></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="enviar">
                <input type="hidden" name="id_sala" value="<?= (int) $sala['id_sala'] ?>">
                <section>
                    <div>
                        <label for="imagens">Imagens:</label>
                        <input type="file" name="imagens[]" id="imagens" accept="image/jpeg,image/png,image/webp" multiple required>
                    </div>
                    <div class="box_button">
                        <a class="button vermelho" href="registros.php?tipo=salas">Voltar</a>
                        <button type="submit" class="verde">Enviar imagens</button>
                    </div>
                </section>
            </form>
        </section>

        <section class="gerenciar_conteudo">
            <div class="gerenciar_titulo">
                <h3>Imagens atuais (<?= count($imagens) ?>)</h3>
                <p>A primeira imagem é a que abre no carrossel. Use as setas para mudar a ordem.</p>
            </div>

            <?php if (count($imagens) === 0): ?>
                <p>Esta sala ainda não tem imagens.</p>
            <?php else: ?>
                <div class="galeria_admin">
                    <?php foreach ($imagens as $pos => $img): ?>
                        <figure class="galeria_item">
                            <img src="<?= htmlspecialchars(img_sala_url($img['caminho']), ENT_QUOTES, 'UTF-8') ?>"
                                alt="Imagem <?= $pos + 1 ?> da sala" loading="lazy">
                            <figcaption>
                                <form action="" method="POST" class="galeria_acoes">
                                    <input type="hidden" name="id_sala" value="<?= (int) $sala['id_sala'] ?>">
                                    <input type="hidden" name="id_imagem" value="<?= (int) $img['id'] ?>">
                                    <button type="submit" name="acao" value="mover" class="button" aria-label="Mover para antes"
                                        onclick="this.form.direcao.value='sobe'" <?= $pos === 0 ? 'disabled' : '' ?>>
                                        <i class="fa-solid fa-arrow-left"></i>
                                    </button>
                                    <input type="hidden" name="direcao" value="">
                                    <span><?= $pos + 1 ?></span>
                                    <button type="submit" name="acao" value="mover" class="button" aria-label="Mover para depois"
                                        onclick="this.form.direcao.value='desce'" <?= $pos === count($imagens) - 1 ? 'disabled' : '' ?>>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                    <button type="submit" name="acao" value="excluir" class="button vermelho" aria-label="Excluir imagem"
                                        onclick="return confirm('Deseja excluir esta imagem?')">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>
</body>

</html>