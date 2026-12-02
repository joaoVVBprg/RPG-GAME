<?php
// Página inicial: manda para o menu (logado) ou para o login.
require_once __DIR__ . '/auth.php';

header('Location: ' . (usuarioLogado() !== null ? 'menu.php' : 'login.php'));
exit;
