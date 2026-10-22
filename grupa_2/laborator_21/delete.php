<?php
if( !isset($_GET['id']) ) header('location:index.php');
$id = $_GET['id'];
$server = "localhost";
$user = "root";
$password = "";
$db = "lectia_11";

//Conexiunea cu DB
$pdo = new PDO(
    'mysql:host=127.0.0.1;port=3306;'
    . 'dbname=' . $db . ';charset=utf8mb4',
    $user,
    $password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

$stmt = $pdo->prepare(
    'DELETE FROM echipamente WHERE id = :id'
);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

header('location:index.php');
exit;
