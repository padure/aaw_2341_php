<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_login();
require_post();
verify_csrf();

$id = valid_task_id($_POST['id'] ?? null);
$status = $_POST['status'] ?? null;
if ($id === 0 || !is_string($status) || !in_array($status, ['noua', 'finalizata'], true)) {
    redirect('dashboard.php?error=invalid');
}

require __DIR__ . '/db.php';
$stmt = $pdo->prepare(
    'UPDATE tasks SET status = :status WHERE id = :id AND user_id = :user_id'
);
$stmt->execute([
    'status' => $status,
    'id' => $id,
    'user_id' => $_SESSION['user_id'],
]);
redirect($stmt->rowCount() > 0 ? 'dashboard.php?msg=updated' : 'dashboard.php?error=not_found');
