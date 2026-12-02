<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="d-flex justify-content-end p-3"><?php botaoSair(); ?></div>
    <div class="container text-center">
        <h1>Crônicas do herói</h1>
        <div class="row row-cols-1 row-cols-md-3 g-3 align-items-stretch">
            <div class="col d-flex">
                <a href="criar.php" class="text-decoration-none w-100">
                    <div class="card h-100 w-100">
                        <div class="card-body">
                            <p class="card-text">Criar personagem</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col d-flex">
                <a href="listar.php" class="text-decoration-none w-100">
                    <div class="card h-100 w-100">
                        <div class="card-body">
                            <p class="card-text">Listar personagens</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col d-flex">
                <a href="combate.php" class="text-decoration-none w-100">
                    <div class="card h-100 w-100">
                        <div class="card-body">
                            <p class="card-text">Combate</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <?php scriptBootstrap(); ?>
</body>
</html>
