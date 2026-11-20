<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $rawUsername = $_POST['username'] ?? null;
    $rawPassword = $_POST['password'] ?? null;
    $username = is_string($rawUsername) ? trim($rawUsername) : '';
    $password = is_string($rawPassword) ? $rawPassword : '';

    if (text_length($username) < 3 || text_length($username) > 50) {
        $errors[] = 'Numele de utilizator trebuie să conțină între 3 și 50 de caractere.';
    }
    if (text_length($password) < 8) {
        $errors[] = 'Parola trebuie să conțină minimum 8 caractere.';
    }
    if (strlen($password) > 72) {
        $errors[] = 'Parola nu poate depăși 72 de octeți.';
    }

    if (!$errors) {
        require __DIR__ . '/db.php';
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)'
            );
            $stmt->execute([
                'username' => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            redirect('login.php?registered=1');
        } catch (PDOException $exception) {
            if ((string) $exception->getCode() === '23000') {
                $errors[] = 'Acest nume de utilizator este deja înregistrat.';
            } else {
                http_response_code(500);
                $errors[] = 'Contul nu a putut fi creat. Încercați din nou.';
            }
        }
    }
}

$pageTitle = 'Creare cont';
$pageContext = 'auth';
$themeReturn = 'register.php';
require __DIR__ . '/partials/header.php';
?>
<section class="auth-section container" aria-labelledby="register-title">
    <div class="auth-aside">
        <span class="eyebrow"><span class="eyebrow-dot"></span> ORGANIZARE PERSONALĂ</span>
        <h1>Un loc pentru<br><span class="accent-text">toate sarcinile tale.</span></h1>
        <p>Gestionează activitățile zilnice dintr-un cont personal, cu acces la propria listă de sarcini.</p>
        <div class="feature-grid">
            <div class="feature-item"><span class="feature-index">01</span><span>Înregistrează sarcini</span></div>
            <div class="feature-item"><span class="feature-index">02</span><span>Urmărește progresul</span></div>
            <div class="feature-item"><span class="feature-index">03</span><span>Marchează finalizarea</span></div>
        </div>
        <div class="decorative-orb decorative-orb-one" aria-hidden="true"></div>
    </div>
    <div class="auth-card">
        <div class="auth-card-top"><span class="mini-label">PASUL 01 / CONT NOU</span></div>
        <h2 id="register-title">Creează un cont</h2>
        <p class="muted auth-intro">Completează câmpurile pentru a începe.</p>
        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="register.php" method="post" class="form-stack">
            <?= csrf_field() ?>
            <div class="form-field">
                <label for="username">Nume de utilizator</label>
                <input id="username" type="text" name="username" minlength="3" maxlength="50" required autocomplete="username" placeholder="Ex.: elev01" value="<?= e($username) ?>">
                <small>Între 3 și 50 de caractere.</small>
            </div>
            <div class="form-field">
                <label for="password">Parolă</label>
                <input id="password" type="password" name="password" minlength="8" required autocomplete="new-password" placeholder="Minimum 8 caractere">
                <small>Minimum 8 caractere, maximum 72 de octeți.</small>
            </div>
            <button type="submit" class="button button-primary button-full">Creează contul <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-alternative">Ai deja un cont? <a href="login.php">Autentifică-te</a></p>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
