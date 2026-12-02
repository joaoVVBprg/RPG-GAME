<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';

if (usuarioLogado() !== null) {
    header('Location: menu.php');
    exit;
}

$erro  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirCsrf();

    $email = trim((string) ($_POST['email'] ?? ''));
    $senha = (string) ($_POST['senha'] ?? '');

    try {
        $stmt = $pdo->prepare('SELECT id_User, nome, senha FROM Usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        // password_verify compara a senha digitada com o hash guardado no banco.
        // A mensagem é a mesma para e-mail inexistente e senha errada (não revela qual dos dois falhou).
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            iniciarSessao((int) $usuario['id_User'], $usuario['nome']);
            header('Location: menu.php');
            exit;
        }
        $erro = 'E-mail ou senha incorretos.';
    } catch (PDOException $e) {
        $erro = 'Não foi possível entrar agora. Tente novamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 460px;">
        <h1 class="text-center mt-5 mb-4" style="color: #C9A227;">Crônicas do herói</h1>

        <div class="card">
            <div class="card-header">Entrar</div>
            <div class="card-body">

                <?php if ($erro !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= h($erro) ?></div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <?= csrfCampo() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="100"
                               value="<?= h($email) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                </form>
            </div>
        </div>

        <p class="text-center mt-3">
            Ainda não tem conta? <a href="cadastro.php" class="text-decoration-none" style="color: #C9A227;">Cadastre-se</a>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>
</html>
