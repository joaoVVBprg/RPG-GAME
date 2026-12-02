<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/layout.php';

$idUser = exigirLogin();

// Personagens do usuário
$stmt = $pdo->prepare('SELECT id_Personagem, nome, vida, forca, stamina, mana, velocidade
                       FROM Personagens WHERE id_User = ? ORDER BY nome');
$stmt->execute([$idUser]);
$personagens = $stmt->fetchAll();

// Poderes deles, agrupados por personagem
$stmt = $pdo->prepare('SELECT p.id_Personagem, p.nome, p.dano, p.custo
                       FROM Poder p JOIN Personagens c ON c.id_Personagem = p.id_Personagem
                       WHERE c.id_User = ? ORDER BY p.id_Poder');
$stmt->execute([$idUser]);
$poderes = [];
foreach ($stmt->fetchAll() as $p) {
    $poderes[$p['id_Personagem']][] = ['nome' => $p['nome'], 'dano' => (int) $p['dano'], 'custo' => (int) $p['custo']];
}

// Dados que o JavaScript vai usar (números como número, nada de HTML)
$dadosJs = [];
foreach ($personagens as $c) {
    $dadosJs[] = [
        'id'         => (int) $c['id_Personagem'],
        'nome'       => $c['nome'],
        'vida'       => (int) $c['vida'],
        'forca'      => (int) $c['forca'],
        'stamina'    => (int) $c['stamina'],
        'mana'       => (int) $c['mana'],
        'velocidade' => (int) $c['velocidade'],
        'poderes'    => $poderes[$c['id_Personagem']] ?? [],
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Combate</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php barraTopo('Combate entre personagens'); ?>

    <div class="container mt-4">

        <!-- 1) escolha dos combatentes -->
        <div class="card mb-4" id="selecao">
            <div class="card-header">Escolha os combatentes</div>
            <div class="card-body">
                <?php if (count($personagens) < 2): ?>
                    <p class="mb-3">Você precisa de pelo menos dois personagens para lutar.</p>
                    <a href="criar.php" class="btn btn-outline-primary">Criar personagem</a>
                <?php else: ?>
                    <div class="row g-3 align-items-end">
                        <div class="col-md">
                            <label for="sel-p1" class="form-label">Personagem 1</label>
                            <select class="form-select" id="sel-p1">
                                <?php foreach ($personagens as $k => $c): ?>
                                    <option value="<?= (int) $c['id_Personagem'] ?>" <?= $k === 0 ? 'selected' : '' ?>><?= h($c['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md">
                            <label for="sel-p2" class="form-label">Personagem 2</label>
                            <select class="form-select" id="sel-p2">
                                <?php foreach ($personagens as $k => $c): ?>
                                    <option value="<?= (int) $c['id_Personagem'] ?>" <?= $k === 1 ? 'selected' : '' ?>><?= h($c['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-auto">
                            <button type="button" class="btn btn-secondary w-100" id="btn-iniciar">Iniciar combate</button>
                        </div>
                    </div>
                    <div class="text-danger small mt-2" id="erro-selecao"></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 2) arena (aparece depois de iniciar) -->
        <div id="arena" class="d-none">
        <!-- combatentes -->
        <div class="row align-items-center g-3">
            <div class="col">
                <!-- border-primary: destaque de quem está na vez (o JS troca entre os dois cards) -->
                <div class="card" id="card-p1">
                    <div class="card-body">
                        <p class="fw-medium mb-3" id="p1-nome"></p>

                        <p class="mb-1 small text-uppercase" style="color: #C9A227;">Vida</p>
                        <div class="progress" role="progressbar" aria-label="Vida do personagem 1">
                            <div class="progress-bar bg-success" id="p1-vida-barra" style="width: 100%"></div>
                        </div>
                        <p class="small opacity-75 mt-1 mb-3" id="p1-vida-texto"></p>

                        <p class="mb-1 small text-uppercase" style="color: #C9A227;">Stamina</p>
                        <div class="progress" role="progressbar" aria-label="Stamina do personagem 1">
                            <div class="progress-bar" id="p1-stamina-barra" style="width: 100%"></div>
                        </div>
                        <p class="small opacity-75 mt-1 mb-3" id="p1-stamina-texto"></p>

                        <p class="mb-1 small text-uppercase" style="color: #C9A227;">Mana</p>
                        <div class="progress" role="progressbar" aria-label="Mana do personagem 1">
                            <div class="progress-bar bg-info" id="p1-mana-barra" style="width: 100%"></div>
                        </div>
                        <p class="small opacity-75 mt-1 mb-0" id="p1-mana-texto"></p>
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <span style="color: #C9A227; display: inline-flex;">
                    <?php include 'assets/img/icon-swords.svg'; ?>
                </span>
            </div>

            <div class="col">
                <div class="card" id="card-p2">
                    <div class="card-body">
                        <p class="fw-medium mb-3" id="p2-nome"></p>

                        <p class="mb-1 small text-uppercase" style="color: #C9A227;">Vida</p>
                        <div class="progress" role="progressbar" aria-label="Vida do personagem 2">
                            <div class="progress-bar bg-danger" id="p2-vida-barra" style="width: 100%"></div>
                        </div>
                        <p class="small opacity-75 mt-1 mb-3" id="p2-vida-texto"></p>

                        <p class="mb-1 small text-uppercase" style="color: #C9A227;">Stamina</p>
                        <div class="progress" role="progressbar" aria-label="Stamina do personagem 2">
                            <div class="progress-bar" id="p2-stamina-barra" style="width: 100%"></div>
                        </div>
                        <p class="small opacity-75 mt-1 mb-3" id="p2-stamina-texto"></p>

                        <p class="mb-1 small text-uppercase" style="color: #C9A227;">Mana</p>
                        <div class="progress" role="progressbar" aria-label="Mana do personagem 2">
                            <div class="progress-bar bg-info" id="p2-mana-barra" style="width: 100%"></div>
                        </div>
                        <p class="small opacity-75 mt-1 mb-0" id="p2-mana-texto"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ações -->
        <div class="mt-4">
            <p class="mb-2 small text-uppercase" style="color: #C9A227;" id="titulo-acao">Escolha sua ação</p>
            <div class="d-flex flex-wrap gap-2" id="acoes">
            </div>
        </div>

        <!-- registro do combate -->
        <div class="card mt-4 mb-4">
            <div class="card-header small text-uppercase">Registro</div>
            <ul class="list-group list-group-flush" id="registro">
            </ul>
        </div>

        <div class="alert alert-success d-none text-center" id="resultado" role="alert">
            <p class="mb-2 fs-5" id="resultado-texto"></p>
            <a href="combate.php" class="btn btn-secondary">Novo combate</a>
        </div>

        </div><!-- /arena -->
    </div>

    <!-- molde de um botão de ação, clonado pelo JS para cada poder -->
    <template id="template-acao">
        <button type="button" class="btn btn-outline-primary"></button>
    </template>

    <script type="application/json" id="dados-personagens"><?= json_encode($dadosJs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
    <script src="assets/js/combate.js"></script>
    <?php scriptBootstrap(); ?>
</body>
</html>
