<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/layout.php';

$idUser = exigirLogin();

// 1. Personagens do usuário (os mais novos primeiro)
$stmt = $pdo->prepare(
    'SELECT id_Personagem, nome, vida, forca, stamina, mana, velocidade
     FROM Personagens
     WHERE id_User = ?
     ORDER BY id_Personagem DESC'
);
$stmt->execute([$idUser]);
$personagens = $stmt->fetchAll();

// 2. Poderes de todos esses personagens numa única consulta, agrupados por personagem
$stmt = $pdo->prepare(
    'SELECT p.id_Personagem, p.nome, p.dano, p.Descricao, p.custo
     FROM Poder p
     JOIN Personagens c ON c.id_Personagem = p.id_Personagem
     WHERE c.id_User = ?
     ORDER BY p.id_Poder'
);
$stmt->execute([$idUser]);

$poderesPorPersonagem = [];
foreach ($stmt->fetchAll() as $poder) {
    $poderesPorPersonagem[$poder['id_Personagem']][] = $poder;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar personagens</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php barraTopo('Listar personagens'); ?>

    <div class="container mt-4">

        <?php mostrarFlash(); ?>

        <?php if (empty($personagens)): ?>
            <div class="text-center py-5">
                <p class="mb-3">Nenhum personagem criado ainda.</p>
                <a href="criar.php" class="btn btn-outline-primary">Criar personagem</a>
            </div>
        <?php endif; ?>

        <?php foreach ($personagens as $personagem): ?>
            <?php $poderes = $poderesPorPersonagem[$personagem['id_Personagem']] ?? []; ?>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-medium"><?= h($personagem['nome']) ?></span>
                    <div class="d-flex gap-2">
                        <a href="editar.php?id=<?= (int) $personagem['id_Personagem'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <!-- excluir muda dados, então vai por POST (não por link) e pede confirmação -->
                        <form action="excluir.php" method="POST" class="d-inline"
                              onsubmit="return confirm('Excluir este personagem e todos os seus poderes?');">
                            <?= csrfCampo() ?>
                            <input type="hidden" name="id" value="<?= (int) $personagem['id_Personagem'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                        </form>
                    </div>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <div class="row text-center">
                            <div class="col">
                                <p class="mb-0 small text-uppercase" style="color: #C9A227;">Vida</p>
                                <p class="mb-0 fs-5"><?= (int) $personagem['vida'] ?></p>
                            </div>
                            <div class="col">
                                <p class="mb-0 small text-uppercase" style="color: #C9A227;">Força</p>
                                <p class="mb-0 fs-5"><?= (int) $personagem['forca'] ?></p>
                            </div>
                            <div class="col">
                                <p class="mb-0 small text-uppercase" style="color: #C9A227;">Stamina</p>
                                <p class="mb-0 fs-5"><?= (int) $personagem['stamina'] ?></p>
                            </div>
                            <div class="col">
                                <p class="mb-0 small text-uppercase" style="color: #C9A227;">Mana</p>
                                <p class="mb-0 fs-5"><?= (int) $personagem['mana'] ?></p>
                            </div>
                            <div class="col">
                                <p class="mb-0 small text-uppercase" style="color: #C9A227;">Velocidade</p>
                                <p class="mb-0 fs-5"><?= (int) $personagem['velocidade'] ?></p>
                            </div>
                        </div>
                    </li>

                    <li class="list-group-item text-center small text-uppercase" style="color: #C9A227;">Poderes</li>

                    <?php if (empty($poderes)): ?>
                        <li class="list-group-item text-center opacity-75" style="background-color: #1C140D;">Nenhum poder</li>
                    <?php endif; ?>

                    <?php foreach ($poderes as $poder): ?>
                        <li class="list-group-item" style="background-color: #1C140D;">
                            <div class="row text-center">
                                <div class="col">
                                    <p class="mb-0"><?= h($poder['nome']) ?></p>
                                </div>
                                <div class="col-4">
                                    <p class="mb-0 opacity-75"><?= h($poder['Descricao'] ?: '—') ?></p>
                                </div>
                                <div class="col">
                                    <p class="mb-0" style="color: #C9A227;"><?= (int) $poder['dano'] ?> dano · <?= (int) $poder['custo'] ?> mana</p>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>

    </div>

    <?php scriptBootstrap(); ?>
</body>
</html>
