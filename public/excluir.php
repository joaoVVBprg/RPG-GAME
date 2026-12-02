<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';

$idUser = exigirLogin();
exigirPost('listar.php');
exigirCsrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    try {
        $pdo->beginTransaction();

        // Confere que o personagem é do usuário logado antes de apagar qualquer coisa
        $dono = $pdo->prepare('SELECT 1 FROM Personagens WHERE id_Personagem = ? AND id_User = ?');
        $dono->execute([$id, $idUser]);

        if ($dono->fetchColumn()) {
            // Poderes primeiro (não dependemos de ON DELETE CASCADE no banco)
            $pdo->prepare('DELETE FROM Poder WHERE id_Personagem = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM Personagens WHERE id_Personagem = ? AND id_User = ?')->execute([$id, $idUser]);
            $pdo->commit();
            flash('success', 'Personagem excluído.');
        } else {
            $pdo->rollBack();
            flash('danger', 'Personagem não encontrado.');
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('danger', 'Não foi possível excluir o personagem.');
    }
}

header('Location: listar.php');
exit;
