<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/validacao.php';

$idUser = exigirLogin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// O personagem precisa existir E ser do usuário logado
$personagem = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT id_Personagem, nome, vida, forca, stamina, mana, velocidade
                           FROM Personagens WHERE id_Personagem = ? AND id_User = ?');
    $stmt->execute([$id, $idUser]);
    $personagem = $stmt->fetch();
}
if (!$personagem) {
    flash('danger', 'Personagem não encontrado.');
    header('Location: listar.php');
    exit;
}

$antigo = pegarAntigo();
if ($antigo) {
    $dados   = $antigo['dados'];
    $poderes = $antigo['poderes'];
} else {
    $dados = $personagem;
    $stmt = $pdo->prepare('SELECT nome, dano, Descricao AS descricao, custo FROM Poder WHERE id_Personagem = ? ORDER BY id_Poder');
    $stmt->execute([$id]);
    $poderes = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar personagem</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php barraTopo('Editar personagem'); ?>
    <div class="container mt-3"><?php mostrarFlash(); ?></div>

    <?php
    $acao = 'atualizar_personagem.php';
    $textoBotao = 'Salvar alterações';
    $idEditar = $id;
    include __DIR__ . '/form_personagem.php';
    ?>

    <?php scriptBootstrap(); ?>
</body>
</html>
