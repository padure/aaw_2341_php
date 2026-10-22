<?php
if (!isset($_GET['id'])) header('location:index.php');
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
    'SELECT id, denumire, categorie, cantitate, created_at
        FROM echipamente WHERE id = :id'
);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$echipament = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editare echipament</title>
    <link rel="stylesheet" href="./css/app.css">
</head>

<body>
    <?php include_once "./partials/menu.php" ?>
    <main>
        <h4 class="title">Modifica un echipament</h4>
        <?php if (isset($_GET['error'])): ?>
            <div class="error">Campurile formularului sunt obligatorii!</div>
        <?php endif; ?>
        <form action="" method="post">
            <div>
                <label for="denumire">Denumire</label>
                <input type="text" name="denumire" id="denumire" value="<?= $echipament['denumire'] ?>" required>
            </div>
            <div>
                <label for="categorie">Categorie</label>
                <select name="categorie" id="categorie" required>
                    <option value="Calculatoare">Calculatoare</option>
                    <option value="Periferice">Periferice</option>
                    <option value="Rețea">Rețea</option>
                    <option value="Altele">Altele</option>
                </select>
            </div>
            <div>
                <label for="cantitate">Cantitate</label>
                <input type="number" name="cantitate" id="cantitate" min="0" value="<?= $echipament['cantitate'] ?>">
            </div>
            <button type="submit" class="submit">Modifica</button>
        </form>
    </main>
</body>

</html>