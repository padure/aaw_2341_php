<?php declare(strict_types=1);
    function calculeazaMedia(array $note): float{
        return array_sum($note) / count($note);
    }
    function estePromovat(float $media): bool{
        return $media >= 5 ? true : false;
    }

    $note = [8, 7, 9, 6, 10];
    $media = calculeazaMedia($note);
    echo $media . " - " . (estePromovat($media) ? "Promovat" : "Nepromovat");

