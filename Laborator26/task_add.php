<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_login();
require_post();
verify_csrf();

$title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
if (text_length($title) < 1 || text_length($title) > 150) {
    redirect('dashboard.php?error=title');
}

require __DIR__ . '/db.php';
$stmt = $pdo->prepare('INSERT INTO tasks (user_id, title) VALUES (:user_id, :title)');
$stmt->execute([
    'user_id' => $_SESSION['user_id'],
    'title' => $title,
]);
redirect('dashboard.php?msg=created');
