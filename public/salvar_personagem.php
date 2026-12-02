<?php
// Recebe o formulário de criar.php e grava o personagem e seus poderes.
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/validacao.php';

$idUser = exigirLogin();
exigirPost('criar.php');
exigirCsrf();

[$dados, $poderes, $erros] = lerPersonagemDoPost();
if ($erros) {
    guardarAntigo($dados, $poderes);
    flash('danger', implode(' ', $erros));
    header('Location: criar.php');
    exit;
}

// Transação: ou grava o personagem e todos os poderes, ou não grava nada
try {
    $pdo->beginTransaction();

    $pdo->prepare('INSERT INTO Personagens (id_User, nome, vida, forca, stamina, mana, velocidade)
                   VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([$idUser, $dados['nome'], $dados['vida'], $dados['forca'],
                   $dados['stamina'], $dados['mana'], $dados['velocidade']]);

    inserirPoderes($pdo, (int) $pdo->lastInsertId(), $poderes);
    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    guardarAntigo($dados, $poderes);
    flash('danger', 'Não foi possível salvar o personagem.');
    header('Location: criar.php');
    exit;
}

flash('success', 'Personagem criado!');
header('Location: listar.php');
exit;
