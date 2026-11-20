<?php
require_once "./config.php";
require_once "./db.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    //Date din formular
    $username = $_POST['username'];
    $password = $_POST['parola'];
    if (
        strlen($username) > 3 ||
        strlen($username) < 50 ||
        strlen($password) > 8
    ) {
        
        //SQL pentru verificare existenta user
        $stmt = $pdo->prepare(
            'SELECT id, username, password_hash FROM users WHERE username = :user'
        );
        $stmt->execute(['user' => $username]);
        $user = $stmt->fetch();
        //Veiricare existenta utilizator
        if (!$user) {
            //Inserarea unui utilizator unic
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)'
            );
            $stmt->execute([
                ':username' => $username,
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT)
            ]);
             $_SESSION['validare'] = "Inregistrare cu succes!";
        }
    } else {
        $_SESSION['validare'] = "Respectati cerintele de inregistrare";
    }
}

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Înregistrare</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <form action="" method="post">
        <div class="mb-6">
            <?php if (isset($_SESSION['validare'])): ?>
                <p><?= $_SESSION['validare']; ?></p>
            <?php endif; ?>
        </div>
        <div class="mb-6">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Username" required minlength="3" maxlength="30">
        </div>
        <div class="mb-6">
            <label for="parola">Parola</label>
            <input type="password" name="parola" id="parola" placeholder="Parola" required minlength="8">
        </div>
        <button type="submit">Înregistrare</button>
    </form>
</body>

</html>