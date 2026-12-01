<?php
$note = [8, 5, 10, 7, 9, 4, 3];
$suma=0;
$insuficiente=0;

foreach($note as $nota){
    $suma+= $nota;

    if($nota < 5){
        $insuficiente++;
    }
}
$media = $suma / count($note);
echo "Media aritmetica:" . number_format($media,2) . "<br>";
echo "Numarul notelor insuficiente:" . $insuficiente;


?>