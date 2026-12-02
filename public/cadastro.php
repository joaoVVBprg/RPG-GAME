<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/conexao.php';

if (usuarioLogado() !== null) {
    header('Location: menu.php');
    exit;
}

$erros = [];
$nome  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirCsrf();

    $nome   = trim((string) ($_POST['nome'] ?? ''));
    $email  = trim((string) ($_POST['email'] ?? ''));
    $senha  = (string) ($_POST['senha'] ?? '');
    $repete = (string) ($_POST['repetir_senha'] ?? '');

    if ($nome === '' || mb_strlen($nome) > 50) {
        $erros[] = 'Informe um nome de usuário com até 50 caracteres.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $erros[] = 'Informe um e-mail válido (até 100 caracteres).';
    }
    // Mesma regra do sistema no terminal: 6 a 12 caracteres, sem espaço
    if (mb_strlen($senha) < 6 || mb_strlen($senha) > 12 || preg_match('/\s/', $senha)) {
        $erros[] = 'A senha deve ter entre 6 e 12 caracteres, sem espaço.';
    }
    if ($senha !== $repete) {
        $erros[] = 'As senhas não coincidem.';
    }

    if (!$erros) {
        try {
            $stmt = $pdo->prepare('SELECT 1 FROM Usuarios WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetchColumn()) {
                $erros[] = 'Já existe uma conta com esse e-mail.';
            } else {
                // Nunca guardar a senha pura: password_hash gera um hash com "sal" embutido
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $pdo->prepare('INSERT INTO Usuarios (nome, email, senha) VALUES (?, ?, ?)')
                    ->execute([$nome, $email, $hash]);

                iniciarSessao((int) $pdo->lastInsertId(), $nome);
                header('Location: menu.php');
                exit;
            }
        } catch (PDOException $e) {
            $erros[] = 'Não foi possível criar a conta agora. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 460px;">
        <h1 class="text-center mt-5 mb-4" style="color: #C9A227;">Crônicas do herói</h1>

        <div class="card">
            <div class="card-header">Criar conta</div>
            <div class="card-body">

                <?php if ($erros): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($erros as $erro): ?>
                                <li><?= h($erro) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="cadastro.php">
                    <?= csrfCampo() ?>

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome de usuário</label>
                        <input type="text" class="form-control" id="nome" name="nome" maxlength="50"
                               value="<?= h($nome) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="100"
                               value="<?= h($email) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha"
                               minlength="6" maxlength="12" required>
                        <div class="form-text">Entre 6 e 12 caracteres, sem espaço.</div>
                    </div>
                    <div class="mb-3">
                        <label for="repetir_senha" class="form-label">Repetir senha</label>
                        <input type="password" class="form-control" id="repetir_senha" name="repetir_senha"
                               minlength="6" maxlength="12" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Criar conta</button>
                </form>
            </div>
        </div>

        <p class="text-center mt-3">
            Já tem conta? <a href="login.php" class="text-decoration-none" style="color: #C9A227;">Entrar</a>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>
</html>
