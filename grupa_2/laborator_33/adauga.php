<?php
    require_once "config.php";

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $adresa = $_POST['adresa'];
        $tip = $_POST['tip'];
        $suprafata = $_POST['suprafata'];
        $nr_camere = $_POST['nr_camere'];
        $pret = $_POST['pret'];

        $sql = "INSERT INTO `imobile` (`adresa`, `tip`, `suprafata`, `nr_camere`, `pret`) 
        VALUES ('".$adresa."', '".$tip."', '".$suprafata."', '".$nr_camere."', '".$pret."')";

        if(mysqli_query($connect, $sql)){
            header("location:index.php");
        }
    }
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adauga imobil</title>
    <link rel="stylesheet" href="./app.css">
</head>
<body>
    <?php require_once "nav.php" ?>
    <form action="" method="post">
        <h3>Adauga un imobil nou</h3>
        <div class="form-group">
            <label for="adresa">Adresa</label>
            <input type="text" name="adresa" id="adresa" placeholder="Adresa">
        </div>
        <div class="form-group">
            <label for="tip">Tipul imobilului</label>
            <input type="text" name="tip" id="tip" placeholder="Tipul imobilului">
        </div>
        <div class="form-group">
            <label for="suprafata">Suprafata imobilului</label>
            <input type="number" name="suprafata" id="suprafata" placeholder="Suprafata imobilului">
        </div>
        <div class="form-group">
            <label for="nr_camere">Numarul de camere ale imobilului</label>
            <input type="number" name="nr_camere" id="nr_camere" placeholder="Numarul de camere ale imobilului">
        </div>
        <div class="form-group">
            <label for="pret">Pretul</label>
            <input type="number" name="pret" id="pret" placeholder="Pretul">
        </div>
        <button type="submit">Adauga</button>
    </form>
</body>
</html>