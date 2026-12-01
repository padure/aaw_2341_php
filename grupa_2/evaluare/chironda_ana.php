<?php
//a
$n=48291;
$suma = 0;
while($n>0){
    $cifra=$n%10;
    $suma=$suma+$cifra;
    $n=intdiv($n, 10);
}
echo "Suma cifrelor este:" . $suma  . "<br>";

//b
$i = 5;

do{
    echo "Ciclul do...while se executa doar o singura data";
}while($i<5);

while($i<5){
    echo "While nu se executa";
}
?>