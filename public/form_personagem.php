<?php
// Formulário compartilhado por criar.php e editar.php.
// Espera: $acao (URL do POST), $textoBotao, $dados (array com nome/vida/...), $poderes (lista), $idEditar (int|null)
$dados = $dados ?? [];
$v = fn(string $campo) => h($dados[$campo] ?? '');
?>
<form action="<?= h($acao) ?>" method="POST" class="container mt-3">
    <?= csrfCampo() ?>
    <?php if (!empty($idEditar)): ?>
        <input type="hidden" name="id" value="<?= (int) $idEditar ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" class="form-control" id="nome" name="nome" maxlength="100" placeholder="Aldric" value="<?= $v('nome') ?>" required>
    </div>

    <p class="fs-4 mb-0" style="color: #C9A227;">Atributos</p>
    <div class="row mt-2">
        <div class="col">
            <div class="mb-3">
                <label for="vida" class="form-label">Vida</label>
                <input type="number" class="form-control" id="vida" name="vida" min="0" placeholder="100" value="<?= $v('vida') ?>" required>
            </div>
            <div class="mb-3">
                <label for="forca" class="form-label">Força</label>
                <input type="number" class="form-control" id="forca" name="forca" min="0" placeholder="10" value="<?= $v('forca') ?>" required>
            </div>
        </div>
        <div class="col">
            <div class="mb-3">
                <label for="stamina" class="form-label">Stamina</label>
                <input type="number" class="form-control" id="stamina" name="stamina" min="0" placeholder="50" value="<?= $v('stamina') ?>" required>
            </div>
            <div class="mb-3">
                <label for="mana" class="form-label">Mana</label>
                <input type="number" class="form-control" id="mana" name="mana" min="0" placeholder="30" value="<?= $v('mana') ?>" required>
            </div>
            <div class="mb-3">
                <label for="velocidade" class="form-label">Velocidade</label>
                <input type="number" class="form-control" id="velocidade" name="velocidade" min="0" placeholder="9" value="<?= $v('velocidade') ?>" required>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <p class="fs-4 mb-0" style="color: #C9A227;">Poderes</p>
        <button class="btn btn-outline-primary" type="button" id="btn-adicionar-poder">+ Adicionar poder</button>
    </div>

    <div class="mt-3" id="lista-poderes"><!-- blocos inseridos pelo JS --></div>

    <div class="mt-4 mb-4">
        <button type="submit" class="btn btn-secondary"><?= h($textoBotao) ?></button>
    </div>
</form>

<template id="template-poder">
    <div class="row g-3 mb-3 align-items-end poder-bloco">
        <div class="col-6">
            <label class="form-label">Nome</label>
            <input type="text" class="form-control campo-nome" maxlength="50" placeholder="Bola de fogo" required>
        </div>
        <div class="col-3">
            <label class="form-label">Dano</label>
            <input type="number" class="form-control campo-dano" min="0" placeholder="25" required>
        </div>
        <div class="col-3">
            <label class="form-label">Custo (mana)</label>
            <input type="number" class="form-control campo-custo" min="0" placeholder="10" required>
        </div>
        <div class="col-10">
            <div class="form-floating">
                <textarea class="form-control campo-descricao" maxlength="100" placeholder="Descrição" style="height: 80px"></textarea>
                <label>Descrição</label>
            </div>
        </div>
        <div class="col-2">
            <button type="button" class="btn btn-danger w-100 btn-remover-poder">Remover</button>
        </div>
    </div>
</template>

<!-- poderes já existentes (edição ou formulário reaberto com erro); o JS cria um bloco para cada -->
<script type="application/json" id="poderes-iniciais"><?= json_encode(array_values($poderes ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="assets/js/form_personagem.js"></script>
