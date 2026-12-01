<?php
$n = 48291;
$suma=0;
while($n>0){
    $suma += $n %10;
    $n = (int)($n/10);
}
echo "Suma cifrelor:" . $suma . "<br>";
$x = 0;
do{
    echo "Executat cu do...while";
}while($x>0);
while($x>0){
    echo "Executat cu while";
}
?>