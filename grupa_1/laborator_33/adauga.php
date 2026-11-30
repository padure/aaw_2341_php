<?php

require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $adresa = $_POST['adresa'];
    $tip = $_POST['tip'];
    $suprafata = $_POST['suprafata'];
    $nr_camere = $_POST['nr_camere'];
    $pretul = $_POST['pretul'];

    $sql = "INSERT INTO `imobile` (`adresa`, `tip`, `suprafata`, `nr_camere`, `pret`) 
        VALUES ('".$adresa."', '".$tip."', ".$suprafata.", ".$nr_camere.", ".$pretul.")";
    
    if (mysqli_query($connect, $sql)) {
        header("location:index.php");
    }

    mysqli_close($connect);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adauga un imobil</title>
    <link rel="stylesheet" href="./app.css">
</head>

<body>
    <form action="" method="post">
        <h4>Adauga un imobil</h4>
        <div class="form-control">
            <label for="adresa">Adresa</label>
            <input type="text" name="adresa" id="adresa">
        </div>
        <div class="form-control">
            <label for="tip">Tip</label>
            <input type="text" name="tip" id="tip">
        </div>
        <div class="form-control">
            <label for="suprafata">Suprafata</label>
            <input type="text" name="suprafata" id="suprafata">
        </div>
        <div class="form-control">
            <label for="nr_camere">Numarul de camere</label>
            <input type="text" name="nr_camere" id="nr_camere">
        </div>
        <div class="form-control">
            <label for="pretul">Pretul</label>
            <input type="text" name="pretul" id="pretul">
        </div>
        <button type="submit">Adauga</button>
    </form>
</body>

</html>