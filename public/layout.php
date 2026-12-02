<?php
// Pedaços de HTML repetidos em várias páginas.

// Barra de topo com "Voltar ao menu" + título + (à direita) nome do usuário e botão Sair
function barraTopo(string $titulo): void
{
    ?>
    <div class="menu d-flex align-items-center gap-2" style="border-bottom: 1px solid #6B1E23; padding: 1rem;">
        <span style="color: #C9A227; display: inline-flex;">
            <?php include __DIR__ . '/assets/img/icon-voltar.svg'; ?>
        </span>
        <a class="menu-item text-decoration-none" href="menu.php" style="color: #C9A227; font-size: 13px;">Voltar ao menu</a>
        <p class="h3 mb-0" style="margin-left: 12px;"><?= h($titulo) ?></p>
        <?php botaoSair(); ?>
    </div>
    <?php
}

function botaoSair(): void
{
    ?>
    <form action="logout.php" method="POST" class="ms-auto d-flex align-items-center gap-2 mb-0">
        <?= csrfCampo() ?>
        <span class="small opacity-75"><?= h($_SESSION['nome'] ?? '') ?></span>
        <button type="submit" class="btn btn-sm btn-outline-primary">Sair</button>
    </form>
    <?php
}

function scriptBootstrap(): void
{
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
    <?php
}
