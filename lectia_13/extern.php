<?php
session_start();

unset($_SESSION['rol']);

session_destroy();

echo "<pre>";
var_dump($_SESSION);
echo "</pre>";