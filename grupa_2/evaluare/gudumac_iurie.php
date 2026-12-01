<?php declare(strict_types=1);
function statistici(float ...$numere): array{
    $suma = 0;
    $minim = $numere[0];
    $maxim = $numere[0];
    $elemente = 0;
    foreach ($numere as $numar) {
        $suma += $numar;
        if ($numar < $minim){
            $minim = $numar;
        }
        if ($numar > $maxim) {
            $maxim = $numar;
        }

        
    }
    $media = $suma / count($numere);
    foreach ($numere as $numar) {
        if($numar > $media) {
            $elemente++;
        }
    }
    return [
        "suma" => $suma,
        "maxim" => $maxim,
        "minim" => $minim,
        "media" => $media,
        "elemente" => $elemente
    ];


}

echo "<pre>";
var_dump(statistici(20, 5,15,30));
echo "</pre>";