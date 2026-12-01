<?php
$elevi =[
['Nume'=> "Ion Melinte" , 'medie'=> 8.91],
['Nume'=> "Maria Silvestu" , 'medie'=> 6.02],
['Nume'=> "Dan Serotei" , 'medie'=> 9.33],
['Nume'=> "Ana Fantana" , 'medie'=> 8.91],
];

function sorteazaElevi(array $elevi): array{
    usort($elevi , function ($a ,$b){
        if ($a['medie'] == $b['medie']){
            return $a['Nume'] <=> $b['Nume'];
        }
        return $b['medie'] <=> $a['medie'];
    });
    return $elevi;
}
$es = sorteazaElevi($elevi);
foreach($es as $elev){
    echo $elev['Nume'] . " - " . $elev['medie'] . "<br>";
}