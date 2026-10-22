<?php
$server = "localhost";
$user = "root";
$password = "";
$db = "lectia_11";

$pdo = new PDO(
    'mysql:host=127.0.0.1;port=3306;'
    . 'dbname='.$db.';charset=utf8mb4',
    $user,
    $password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

$stmt = $pdo->prepare(
    'SELECT id, denumire, categorie, cantitate FROM echipamente'
);
$stmt->execute();
$echipamente = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pdo = null;
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lectia 11 - CRUD</title>
    <link rel="stylesheet" href="./css/app.css">
</head>

<body>
    <?php include_once "./partials/menu.php" ?>
    <main>
        <h4 class="title">Lista echipamentelor din sistem</h4>
        <section class="echipamente">
            <?php if (isset($echipamente)): ?>
                <?php foreach ($echipamente as $echipament): ?>
                    <div class="card">
                        <h5>Denumire: <?= $echipament['denumire'] ?></h5>
                        <h5>Categori: <?= $echipament['categorie'] ?></h5>
                        <h5>Cantitate: <?= $echipament['cantitate'] ?></h5>
                        <a  href="delete.php?id=<?=$echipament['id']?>"
                            onclick="return confirm('Esti sigur?');" 
                            class="delete">
                           Sterge
                        </a>
                        <a  href="edit.php?id=<?=$echipament['id']?>" class="edit">
                           Modifica
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
    <footer>
        <p>Padure Gheorghe, AAW2341</p>
    </footer>
</body>

</html>