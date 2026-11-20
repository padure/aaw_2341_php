<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    // Mesaj identic indiferent dacă utilizatorul sau parola sunt greșite.
    $error = 'Numele de utilizator sau parola este incorectă.';
    if ($username !== '' && $password !== '') {
        require __DIR__ . '/db.php';
        $stmt = $pdo->prepare(
            'SELECT id, username, password_hash FROM users WHERE username = :u'
        );
        $stmt->execute(['u' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            redirect('dashboard.php');
        }
    }
}

$pageTitle = 'Autentificare';
$pageContext = 'auth';
$themeReturn = 'login.php';
require __DIR__ . '/partials/header.php';
?>
<section class="auth-section container" aria-labelledby="login-title">
    <div class="auth-aside">
        <span class="eyebrow"><span class="eyebrow-dot"></span> ORGANIZARE PERSONALĂ</span>
        <h1>Mai multă claritate.<br><span class="accent-text">Mai puține griji.</span></h1>
        <p>Planifică-ți activitățile și urmărește ceea ce ai realizat, într-un singur loc.</p>
        <div class="feature-grid">
            <div class="feature-item"><span class="feature-index">01</span><span>Lista ta personală</span></div>
            <div class="feature-item"><span class="feature-index">02</span><span>Progres la vedere</span></div>
            <div class="feature-item"><span class="feature-index">03</span><span>Interfață adaptabilă</span></div>
        </div>
        <div class="decorative-orb decorative-orb-one" aria-hidden="true"></div>
    </div>
    <div class="auth-card">
        <div class="auth-card-top"><span class="mini-label">BINE AI REVENIT</span></div>
        <h2 id="login-title">Intră în cont</h2>
        <p class="muted auth-intro">Autentifică-te pentru a accesa sarcinile tale.</p>
        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success" role="status">Contul a fost creat. Te poți autentifica.</div>
        <?php elseif (isset($_GET['logged_out'])): ?>
            <div class="alert alert-success" role="status">Te-ai deconectat din cont.</div>
        <?php endif; ?>
        <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form action="login.php" method="post" class="form-stack">
            <?= csrf_field() ?>
            <div class="form-field">
                <label for="username">Nume de utilizator</label>
                <input id="username" type="text" name="username" required autocomplete="username" maxlength="50" placeholder="Introdu numele de utilizator" value="<?= e($username) ?>">
            </div>
            <div class="form-field">
                <label for="password">Parolă</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Introdu parola">
            </div>
            <button type="submit" class="button button-primary button-full">Autentificare <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-alternative">Nu ai un cont? <a href="register.php">Creează unul</a></p>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
