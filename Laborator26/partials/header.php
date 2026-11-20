<?php
// Variabile așteptate: $pageTitle, $pageContext, $themeReturn.
$theme = current_theme();
$isAuthenticated = !empty($_SESSION['user_id']) && is_int($_SESSION['user_id']);
$nextTheme = $theme === 'light' ? 'dark' : 'light';
?>
<!doctype html>
<html lang="ro" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?= $theme === 'dark' ? 'dark light' : 'light dark' ?>">
    <meta name="description" content="Sarcinile mele – listă personală de sarcini">
    <title><?= e($pageTitle) ?> | Sarcinile mele</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $pageContext === 'app' ? 'page-app' : 'page-auth' ?>">
<div class="site-shell">
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="index.php" aria-label="Sarcinile mele – pagina principală">
                <span class="brand-mark" aria-hidden="true">
                    <span></span><span></span><span></span><span></span>
                </span>
                <span>Sarcinile <strong>mele</strong><small>SPAȚIUL TĂU DE LUCRU</small></span>
            </a>
            <nav class="header-actions" aria-label="Navigare principală">
                <?php if ($isAuthenticated): ?>
                    <span class="account-chip" title="Cont autentificat">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.6-4 3-6 7-6s6.4 2 7 6"/></svg>
                        <span><?= e($_SESSION['username']) ?></span>
                    </span>
                <?php endif; ?>
                <form action="preferinte.php" method="post" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="tema" value="<?= e($nextTheme) ?>">
                    <input type="hidden" name="return_to" value="<?= e($themeReturn) ?>">
                    <button type="submit" class="icon-button theme-button" title="<?= $theme === 'light' ? 'Activează tema întunecată' : 'Activează tema luminoasă' ?>" aria-label="<?= $theme === 'light' ? 'Activează tema întunecată' : 'Activează tema luminoasă' ?>">
                        <?php if ($theme === 'light'): ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20.5 15.2A8.5 8.5 0 0 1 8.8 3.5a8.5 8.5 0 1 0 11.7 11.7Z"/></svg>
                        <?php else: ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                        <?php endif; ?>
                    </button>
                </form>
                <?php if ($isAuthenticated): ?>
                    <form action="logout.php" method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <button type="submit" class="button button-ghost button-sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h5a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-5"/></svg>
                            <span>Deconectare</span>
                        </button>
                    </form>
                <?php else: ?>
                    <a class="header-link" href="login.php">Autentificare</a>
                    <a class="button button-outline button-sm" href="register.php">Creare cont</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="main-content">
