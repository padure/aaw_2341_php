<?php declare(strict_types=1);
function aduna(float $a, float $b): float{
    return $a + $b;
}
function scade(float $a, float $b): float{
    return $a - $b;
}
function inmulteste(float $a, float $b): float{
    return $a * $b;
}
function imparte(float $a, float $b): float|string{
    if($b != 0) return round($a / $b, 2) ;
    return "Verificati valorile instroduse!";
}

echo imparte(23, 0);
