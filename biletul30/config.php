<?php
$server = "localhost";
$user = "root";
$password = "";
$db = "biletul30";

try {
    $connect = new PDO(
        "mysql:host=$server;dbname=$db", 
        $user, 
        $password
    );
    // set the PDO error mode to exception
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect. " . $e->getMessage());
}