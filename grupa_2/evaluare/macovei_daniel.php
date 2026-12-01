<?php
$note = [8, 5, 1, 7, 9, 4];
$suma = 0;
$insuficiente = 0;
foreach($note as $nota){
    $suma += $nota;

    if($nota < 5){
        $insuficiente++;
    }
}
$media = $suma / count($note);
echo "Media notelor este: " . number_format($media, 2) . "<br>";
echo "Note insuficiente: " . $insuficiente;