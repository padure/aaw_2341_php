<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tema = $_POST['tema'] ?? 'light';
    if (!in_array($tema, ['light', 'dark'], true)) {
        $tema = 'light';
    }
    setcookie('tema', $tema, [
        'expires' => time() + 30 * 86400,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
                    && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: ex8.php');
    exit;
}
?>
<form method="post">
    <label>Tema:
        <select name="tema">
            <option value="light">Deschisă</option>
            <option value="dark">Întunecată</option>
        </select>
    </label>
    <button type="submit">Salvează</button>
</form>
