<?php
// Recebe o formulário de editar.php. Atualiza os atributos e troca a lista de poderes.
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/validacao.php';

$idUser = exigirLogin();
exigirPost('listar.php');
exigirCsrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: listar.php');
    exit;
}

[$dados, $poderes, $erros] = lerPersonagemDoPost();
if ($erros) {
    guardarAntigo($dados, $poderes);
    flash('danger', implode(' ', $erros));
    header('Location: editar.php?id=' . $id);
    exit;
}

try {
    $pdo->beginTransaction();

    // "AND id_User = ?" garante que só o dono altera o personagem
    $stmt = $pdo->prepare('UPDATE Personagens SET nome = ?, vida = ?, forca = ?, stamina = ?, mana = ?, velocidade = ?
                           WHERE id_Personagem = ? AND id_User = ?');
    $stmt->execute([$dados['nome'], $dados['vida'], $dados['forca'], $dados['stamina'],
                    $dados['mana'], $dados['velocidade'], $id, $idUser]);

    // rowCount pode ser 0 se nada mudou; por isso conferimos a posse com um SELECT
    $dono = $pdo->prepare('SELECT 1 FROM Personagens WHERE id_Personagem = ? AND id_User = ?');
    $dono->execute([$id, $idUser]);
    if (!$dono->fetchColumn()) {
        $pdo->rollBack();
        flash('danger', 'Personagem não encontrado.');
        header('Location: listar.php');
        exit;
    }

    // Simples: apaga os poderes antigos e grava os novos
    $pdo->prepare('DELETE FROM Poder WHERE id_Personagem = ?')->execute([$id]);
    inserirPoderes($pdo, $id, $poderes);

    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    guardarAntigo($dados, $poderes);
    flash('danger', 'Não foi possível salvar as alterações.');
    header('Location: editar.php?id=' . $id);
    exit;
}

flash('success', 'Personagem atualizado!');
header('Location: listar.php');
exit;
