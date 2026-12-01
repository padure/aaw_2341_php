<?php
declare(strict_types=1);
function analizeazaRezultate(array $note): array
{
    $noteValori = array_filter($note, fn($val) => is_int($val) || is_float($val));
    if(empty($noteValori)){
        return[
            'media'=> 0.0,
            'max'=> 0,
            'min'=> 0,
            'promovate'=> 0,
            'nepromovate'=> 0,
        ];
    }

    $noteTotal = count($noteValori);
    $promovate =count(array_filter($noteValori, fn($n) => $n >= 5));
    return[
            'media'=> round(array_sum($noteValori) / $noteTotal, 2),
            'max'=> max($noteValori),
            'min'=> min($noteValori),
            'promovate'=> $promovate,
            'nepromovate'=> $noteTotal - $promovate,
        ];
}
$date = [2, 8, 10, 9.5, 7, "absent", null];
$rezultat = analizeazaRezultate($date);

echo "<pre>";
print_r($rezultat);
echo "</pre>";
