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
function imparte(float $a, float $b): float{
    return $b != 0 ? round($a / $b, 2) : 0.0;
}
