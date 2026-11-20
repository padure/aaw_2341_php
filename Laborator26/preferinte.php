<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_post();
verify_csrf();

$theme = $_POST['tema'] ?? null;
if (!is_string($theme) || !in_array($theme, ['light', 'dark'], true)) {
    http_response_code(400);
    exit('Tema selectată nu este validă.');
}

$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
setcookie('tema', $theme, [
    'expires' => time() + 7 * 24 * 60 * 60,
    'path' => '/',
    'secure' => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Redirecționăm numai spre pagini cunoscute, nu spre URL-uri furnizate de client.
$returnTo = $_POST['return_to'] ?? null;
$allowedPages = ['login.php', 'register.php', 'dashboard.php'];
$destination = is_string($returnTo) && in_array($returnTo, $allowedPages, true)
    ? $returnTo
    : 'index.php';
redirect($destination);
