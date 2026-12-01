<?php
 function putere(int $baza, int $exp = 2): int {
    $rezultat = 1;

    for($i = 0;$i < $exp;$i++) {
        $rezultat = $rezultat * $baza;
    }
    return $rezultat;
 }

 echo "putere(5) = " . putere(5) . "<br>";
 echo "putere(2,10) = " . putere(2, 10) . "<br>";

 function schimba(&$a, &$b){
    $temp = $a;
    $a = $b;
    $b = $temp;
 }

 $x = 3;
 $y = 8;

 schimba($x,$y);

 echo "Schimbarile: x=$x,y=$y";