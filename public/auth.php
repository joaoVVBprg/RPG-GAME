<?php
// Sessão, login e proteção contra CSRF. Incluído no começo de toda página que usa usuário logado.

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,    // o JavaScript não consegue ler o cookie da sessão
        'cookie_samesite' => 'Lax',   // o cookie não vai em requisições vindas de outros sites
    ]);
}

// Escapa texto antes de colocar no HTML (evita injeção de HTML/JS)
function h($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// id do usuário logado, ou null se ninguém estiver logado
function usuarioLogado(): ?int
{
    return isset($_SESSION['id_user']) ? (int) $_SESSION['id_user'] : null;
}

// Use no topo das páginas protegidas: manda para o login se não houver sessão
function exigirLogin(): int
{
    $id = usuarioLogado();
    if ($id === null) {
        header('Location: login.php');
        exit;
    }
    return $id;
}

// Guarda o usuário na sessão depois de login/cadastro
function iniciarSessao(int $idUser, string $nome): void
{
    session_regenerate_id(true);   // troca o id da sessão (evita fixação de sessão)
    $_SESSION['id_user'] = $idUser;
    $_SESSION['nome']    = $nome;
}

// Aceita só requisições POST (formulários que alteram dados)
function exigirPost(string $voltarPara): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $voltarPara);
        exit;
    }
}

// --- CSRF: um token por sessão, enviado em todo formulário POST e conferido no servidor ---
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfCampo(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrfToken()) . '">';
}

function exigirCsrf(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $enviado)) {
        http_response_code(403);
        exit('Requisição inválida. Volte, recarregue a página e tente de novo.');
    }
}

// --- Mensagens que sobrevivem a um redirecionamento (aparecem uma vez e somem) ---
function flash(string $tipo, string $texto): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
}

function mostrarFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . h($f['tipo']) . '" role="alert">' . h($f['texto']) . '</div>';
    }
}
