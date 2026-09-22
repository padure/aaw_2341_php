<?php declare(strict_types=1);
    function calculeazaPretFinal(
        float $pret,
        int $cantitate = 1,
        float $reducere = 0
    ): float{
        return ($reducere >= 0 && $reducere <= 100 )
                ? $cantitate * $pret * ((100 - $reducere) / 100)
                : 0.0;    
    }

    $total = calculeazaPretFinal(pret: 120.0, cantitate: 3, reducere: 10);
    echo $total; // 324
