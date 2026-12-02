<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/validacao.php';
exigirLogin();

// Se voltou de um erro de validação, reaproveita o que foi digitado
$antigo  = pegarAntigo();
$dados   = $antigo['dados'] ?? [];
$poderes = $antigo['poderes'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar personagem</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php barraTopo('Criar personagem'); ?>
    <div class="container mt-3"><?php mostrarFlash(); ?></div>

    <?php
    $acao = 'salvar_personagem.php';
    $textoBotao = 'Salvar personagem';
    $idEditar = null;
    include __DIR__ . '/form_personagem.php';
    ?>

    <?php scriptBootstrap(); ?>
</body>
</html>
