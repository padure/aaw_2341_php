<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function text_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $length = preg_match_all('/./us', $value);
    return $length === false ? strlen($value) : $length;
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function require_login(): void
{
    if (empty($_SESSION['user_id']) || !is_int($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Metodă HTTP nepermisă.');
    }
}

function verify_csrf(): void
{
    $supplied = $_POST['csrf'] ?? null;
    if (!is_string($supplied) || !hash_equals((string) $_SESSION['csrf'], $supplied)) {
        http_response_code(403);
        exit('Cerere nevalidă.');
    }
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function current_theme(): string
{
    $theme = $_COOKIE['tema'] ?? 'light';
    return is_string($theme) && in_array($theme, ['light', 'dark'], true) ? $theme : 'light';
}

function valid_task_id(mixed $value): int
{
    if (!is_string($value) && !is_int($value)) {
        return 0;
    }

    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : (int) $id;
}
