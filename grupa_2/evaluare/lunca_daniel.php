<?php declare(strict_types=1);
function sumaNumere(array $date): float
{
    $suma = 0;
    foreach ($date as $valoare) {
        if (is_array($valoare)) {
            $suma += sumaNumere($valoare);
        } elseif (is_numeric($valoare)) {
            $suma += (float) $valoare;
        }
    }
    return $suma;

}
$date = [10, 2, [1, 2], "text", ["1"]];
echo sumaNumere($date);
?>