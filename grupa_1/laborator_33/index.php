<?php

require_once "config.php";

$sql = "SELECT * FROM imobile";

$result = mysqli_query($connect, $sql);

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
    <h3>Lista imobilelor</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Adresa</th>
                <th>Tip</th>
                <th>Suprafata</th>
                <th>Numarul de camere</th>
                <th>Pretul</th>
                <th>Optiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php while($data = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $data['adresa']; ?></td>
                    <td><?= $data['tip']; ?></td>
                    <td><?= $data['suprafata']; ?></td>
                    <td><?= $data['nr_camere']; ?></td>
                    <td><?= $data['pret']; ?></td>
                    <td>
                        <a href="editeaza.php">Edit</a>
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