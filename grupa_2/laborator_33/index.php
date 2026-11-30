<?php
    require_once "config.php";

    $sql = "SELECT * FROM imobile";

    $result = mysqli_query($connect, $sql);
    $nr = 0;
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista imobilelor</title>
    <link rel="stylesheet" href="./app.css">
</head>
<body>
    <?php require_once "nav.php" ?>
    <h3>Imobilele din sistem</h3>
    <table border="1">
        <thead>
            <tr>
                <th>#</th>
                <th>Adresa</th>
                <th>Tipul</th>
                <th>Suprafata</th>
                <th>Numarul de camere</th>
                <th>Pretul</th>
                <th>Actiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php while( $imobil = mysqli_fetch_assoc($result) ): ?>
                <?php $nr++; ?>
                <tr>
                    <td><?= $nr ?></td>
                    <td><?= $imobil['adresa'] ?></td>
                    <td><?= $imobil['tip'] ?></td>
                    <td><?= $imobil['suprafata'] ?></td>
                    <td><?= $imobil['nr_camere'] ?></td>
                    <td><?= $imobil['pret'] ?></td>
                    <td>
                        <a href="editeaza.php?id=<?=$imobil['id']?>">Edit</a>
                        <form action="sterge.php" method="post">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>