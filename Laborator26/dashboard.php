<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_login();
require __DIR__ . '/db.php';

$stmt = $pdo->prepare(
    'SELECT id, title, status, created_at FROM tasks
     WHERE user_id = :user_id ORDER BY created_at DESC, id DESC'
);
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$tasks = $stmt->fetchAll();

$total = count($tasks);
$completed = 0;
foreach ($tasks as $task) {
    if ($task['status'] === 'finalizata') {
        $completed++;
    }
}
$pending = $total - $completed;
$progress = $total ? (int) round($completed / $total * 100) : 0;

$filter = $_GET['filter'] ?? 'toate';
if (!is_string($filter) || !in_array($filter, ['toate', 'noua', 'finalizata'], true)) {
    $filter = 'toate';
}
$visibleTasks = $filter === 'toate'
    ? $tasks
    : array_values(array_filter($tasks, static fn (array $task): bool => $task['status'] === $filter));

$notices = [
    'created' => 'Sarcina a fost adăugată.',
    'updated' => 'Statusul sarcinii a fost actualizat.',
    'deleted' => 'Sarcina a fost ștearsă.',
];
$errors = [
    'title' => 'Titlul trebuie să aibă între 1 și 150 de caractere.',
    'not_found' => 'Sarcina nu există sau nu îți aparține.',
    'invalid' => 'Datele trimise nu sunt valide.',
];
$noticeKey = is_string($_GET['msg'] ?? null) ? $_GET['msg'] : '';
$errorKey = is_string($_GET['error'] ?? null) ? $_GET['error'] : '';

$pageTitle = 'Panoul meu';
$pageContext = 'app';
$themeReturn = 'dashboard.php';
require __DIR__ . '/partials/header.php';
?>
<div class="container dashboard-container">
    <section class="dashboard-heading" aria-labelledby="dashboard-title">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span> PANOU PERSONAL</span>
            <h1 id="dashboard-title">Bine ai revenit, <span class="accent-text"><?= e($_SESSION['username']) ?></span></h1>
            <p class="muted">Organizează-ți activitățile și urmărește progresul.</p>
        </div>
        <span class="today-badge"><?= e(date('d.m.Y')) ?></span>
    </section>

    <?php if (isset($notices[$noticeKey])): ?>
        <div class="alert alert-success dashboard-alert" role="status"><?= e($notices[$noticeKey]) ?></div>
    <?php endif; ?>
    <?php if (isset($errors[$errorKey])): ?>
        <div class="alert alert-error dashboard-alert" role="alert"><?= e($errors[$errorKey]) ?></div>
    <?php endif; ?>

    <section class="stats-grid" aria-label="Statistica sarcinilor">
        <div class="stat-card"><div class="stat-top"><span>Total sarcini</span><span class="stat-icon stat-icon-blue">≡</span></div><strong><?= $total ?></strong><span class="stat-note">În lista personală</span></div>
        <div class="stat-card"><div class="stat-top"><span>De realizat</span><span class="stat-icon stat-icon-orange">◷</span></div><strong><?= $pending ?></strong><span class="stat-note">Sarcini în așteptare</span></div>
        <div class="stat-card"><div class="stat-top"><span>Finalizate</span><span class="stat-icon stat-icon-green">✓</span></div><strong><?= $completed ?></strong><span class="stat-note">Sarcini încheiate</span></div>
        <div class="stat-card stat-card-progress"><div class="stat-top"><span>Progres</span><span class="stat-icon stat-icon-violet">↗</span></div><strong><?= $progress ?>%</strong><progress class="progress-track" max="100" value="<?= $progress ?>" aria-label="Progresul sarcinilor"><?= $progress ?>%</progress></div>
    </section>

    <div class="content-grid">
        <section class="surface-card create-card" aria-labelledby="add-title">
            <span class="section-label">SARCINĂ NOUĂ</span>
            <h2 id="add-title">Adaugă o activitate</h2>
            <p class="muted">Scrie ce ai de realizat. Poți marca sarcina drept finalizată mai târziu.</p>
            <form action="task_add.php" method="post" class="form-stack">
                <?= csrf_field() ?>
                <div class="form-field">
                    <label for="title">Titlul sarcinii</label>
                    <textarea id="title" name="title" maxlength="150" rows="3" required placeholder="Ex.: Pregătește materialele pentru laborator"></textarea>
                    <small>1–150 de caractere.</small>
                </div>
                <button type="submit" class="button button-primary button-full"><span class="add-symbol" aria-hidden="true">+</span> Adaugă sarcina</button>
            </form>
            <div class="info-note"><span aria-hidden="true">i</span><p>Sarcinile sunt asociate contului tău și nu pot fi modificate din alte conturi.</p></div>
        </section>

        <section class="surface-card tasks-card" aria-labelledby="tasks-title">
            <div class="tasks-head">
                <div><span class="section-label">LISTA PERSONALĂ</span><h2 id="tasks-title">Sarcinile mele <span class="tasks-count"><?= $total ?></span></h2></div>
            </div>
            <nav class="filter-tabs" aria-label="Filtrarea sarcinilor">
                <a href="dashboard.php?filter=toate" class="filter-tab <?= $filter === 'toate' ? 'active' : '' ?>" <?= $filter === 'toate' ? 'aria-current="page"' : '' ?>>Toate <span><?= $total ?></span></a>
                <a href="dashboard.php?filter=noua" class="filter-tab <?= $filter === 'noua' ? 'active' : '' ?>" <?= $filter === 'noua' ? 'aria-current="page"' : '' ?>>De realizat <span><?= $pending ?></span></a>
                <a href="dashboard.php?filter=finalizata" class="filter-tab <?= $filter === 'finalizata' ? 'active' : '' ?>" <?= $filter === 'finalizata' ? 'aria-current="page"' : '' ?>>Finalizate <span><?= $completed ?></span></a>
            </nav>

            <?php if (!$visibleTasks): ?>
                <div class="empty-state">
                    <div class="empty-illustration" aria-hidden="true"><svg viewBox="0 0 64 64" fill="none"><rect x="13" y="11" width="38" height="44" rx="7" stroke="currentColor" stroke-width="2.5"/><path d="M23 25h18M23 34h18M23 43h11" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><circle cx="47" cy="48" r="11" fill="currentColor"/><path d="m42 48 3 3 6-7" stroke="var(--surface)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                    <h3><?= $filter === 'toate' ? 'Lista este goală' : 'Nu există sarcini în această categorie' ?></h3>
                    <p class="muted"><?= $filter === 'toate' ? 'Adaugă prima ta sarcină folosind formularul alăturat.' : 'Selectează alt filtru sau adaugă o sarcină nouă.' ?></p>
                </div>
            <?php else: ?>
                <ul class="task-list">
                    <?php foreach ($visibleTasks as $task): ?>
                        <?php $isDone = $task['status'] === 'finalizata'; ?>
                        <li class="task-item <?= $isDone ? 'is-complete' : '' ?>">
                            <form action="task_update.php" method="post" class="task-toggle-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                                <input type="hidden" name="status" value="<?= $isDone ? 'noua' : 'finalizata' ?>">
                                <button class="task-check <?= $isDone ? 'checked' : '' ?>" type="submit" aria-label="<?= $isDone ? 'Marchează sarcina drept nouă' : 'Marchează sarcina drept finalizată' ?>: <?= e($task['title']) ?>" title="<?= $isDone ? 'Marchează ca de realizat' : 'Marchează ca finalizată' ?>">
                                    <?php if ($isDone): ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m5 12 4.5 4.5L19 7"/></svg><?php endif; ?>
                                </button>
                            </form>
                            <div class="task-body"><p class="task-title"><?= e($task['title']) ?></p><div class="task-meta"><span class="status-label <?= $isDone ? 'status-done' : 'status-new' ?>"><?= $isDone ? 'Finalizată' : 'De realizat' ?></span><span class="meta-divider" aria-hidden="true"></span><time datetime="<?= e($task['created_at']) ?>"><?= e(date('d.m.Y', strtotime($task['created_at']))) ?></time></div></div>
                            <form action="task_delete.php" method="post" class="task-delete-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                                <button type="submit" class="icon-button delete-button" title="Șterge sarcina" aria-label="Șterge sarcina: <?= e($task['title']) ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M10 3h4m4 4-.7 13H6.7L6 7m4 4v6m4-6v6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="task-footer"><span>Se afișează <?= count($visibleTasks) ?> din <?= $total ?> sarcini</span><span>Sortare: cele mai recente</span></div>
        </section>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
