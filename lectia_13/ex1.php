<?php
session_start();

$_SESSION['utilizator'] = 'Ana';
$_SESSION['rol'] = 'elev';
$_SESSION['vizite'] = ($_SESSION['vizite'] ?? 0) + 1;

echo 'Salut, ' . htmlspecialchars($_SESSION['utilizator']);
echo ' | Vizite: ' . $_SESSION['vizite'];

echo "<pre>";
var_dump($_SESSION);
echo "</pre>";

