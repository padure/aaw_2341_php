<?php
session_start();
$_SESSION['vizite'] = ($_SESSION['vizite'] ?? 0) + 1;
if(!isset( $_SESSION["prima"] )){
    $_SESSION["prima"] = time();
}
$tema = $_COOKIE['tema'] ?? 'light';
?>
<!doctype html>
<html lang="ro">
<head><meta charset="utf-8"><title>Stare PHP</title></head>
<body>
    <h1>Exemplu: Session și Cookie</h1>
    <p>Prima accesare: <?= date("d-m-Y, h:i:s", $_SESSION['prima']) ?></p>
    <p>Accesări în sesiune: <?= $_SESSION['vizite'] ?></p>
    <p>Tema salvată: <?= htmlspecialchars($tema) ?></p>
    <a href="preferinte.php">Schimbă tema</a>
    <a href="logout.php">Resetează sesiunea</a>
</body>
</html>
