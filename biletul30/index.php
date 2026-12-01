<?php
    require_once "config.php";
    
    $sql = "SELECT a.id, a.student_name, a.date, a.start_time, a.end_time, b.name AS space_name, b.location 
    FROM bookings AS a 
    INNER JOIN study_spaces AS b ON b.id = a.space_id";

    $stmt = $connect->prepare($sql);
    $stmt->execute();
    $rezervari = $stmt->fetchAll();
    $stmt = null;
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem de monitorizare a inregistrarilor</title>
    <link rel="stylesheet" href="./app.css">
</head>
<body>
    <header>
        <nav>
            <a href="./index.php">Acasa</a>
        </nav>
    </header>
    <main>
        <h3>Lisata rezervărilor din sistem</h3>
        <table>
            <thead>
                <tr>
                    <th>Nume spatiu</th>
                    <th>Nume student</th>
                    <th>Data</th>
                    <th>Intervalul de ore</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rezervari as $rezervare) : ?>
                    <tr>
                        <td><?= $rezervare['space_name'] ?> - <?= $rezervare['location'] ?></td>
                        <td><?= $rezervare['student_name'] ?></td>
                        <td><?= $rezervare['date'] ?></td>
                        <td><?= substr($rezervare['start_time'], 0, 5) . " - " . substr($rezervare['end_time'], 0, 5) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
    <footer>
        Biletul 30, Nume prenume, email
    </footer>
</body>
</html>