<?php
$server = "localhost";
$user = "root";
$password = "";
$db = "lectia_11";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $denumire = $_POST['denumire'];
    $categorie = $_POST['categorie'];
    $cantitate = $_POST['cantitate'];

    if( !strlen($denumire) || !strlen($categorie) || !strlen($cantitate) ){
        header('location:insert.php?error=empty');
        exit;
    }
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
        'INSERT INTO echipamente
         (denumire, categorie, cantitate)
         VALUES (:denumire, :categorie, :cantitate)'
    );
    $stmt->bindValue(':denumire', $denumire, PDO::PARAM_STR);
    $stmt->bindValue(':categorie', $categorie, PDO::PARAM_STR);
    $stmt->bindValue(':cantitate', $cantitate, PDO::PARAM_INT);
    $stmt->execute();
    header('location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserare Echipament</title>
    <link rel="stylesheet" href="./css/app.css">
</head>

<body>
    <?php include_once "./partials/menu.php" ?>
    <main>
        <h4 class="title">Adauga un echipament</h4>
        <?php if(isset($_GET['error'])): ?>
            <div class="error">Campurile formularului sunt obligatorii!</div>
        <?php endif; ?>
        <form action="" method="post">
            <div>
                <label for="denumire">Denumire</label>
                <input type="text" name="denumire" id="denumire">
            </div>
            <div>
                <label for="categorie">Categorie</label>
                <select name="categorie" id="categorie" >
                    <option value="Calculatoare">Calculatoare</option>
                    <option value="Periferice">Periferice</option>
                    <option value="Rețea">Rețea</option>
                    <option value="Altele">Altele</option>
                </select>
            </div>
            <div>
                <label for="cantitate">Cantitate</label>
                <input type="number" name="cantitate" id="cantitate" min="0" >
            </div>
            <button type="submit" class="submit">Adauga</button>
        </form>
    </main>
</body>

</html>