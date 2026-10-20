<?php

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
        <form action="" method="post">
            <div>
                <label for="denumire">Denumire</label>
                <input type="text" name="denumire" id="denumire">
            </div>
            <div>
                <label for="categorie">Categorie</label>
                <select name="categorie" id="categorie">
                    <option value="Calculatoare">Calculatoare</option>
                    <option value="Periferice">Periferice</option>
                    <option value="Rețea">Rețea</option>
                    <option value="Altele">Altele</option>
                </select>
            </div>
            <div>
                <label for="cantitate">Cantitate</label>
                <input type="number" name="cantitate" id="cantitate" min="0">
            </div>
            <button type="submit" class="submit">Adauga</button>
        </form>
    </main>
</body>

</html>