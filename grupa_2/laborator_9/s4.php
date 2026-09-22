<?php declare(strict_types=1);
function statistica(int ...$numere): array{
    return
    count($numere) >= 0 
        ? ["Elemente" => count($numere), 
            "Suma"    => array_sum($numere), 
            "Minim"   => min($numere), 
            "Maxim"   => max($numere), 
            "Media"   => array_sum($numere)/count($numere)]
        : [];
}

$rezultat = statistica(5, 8, 10, 2, 15);
echo "<pre>";
var_dump($rezultat);
echo "</pre>";
