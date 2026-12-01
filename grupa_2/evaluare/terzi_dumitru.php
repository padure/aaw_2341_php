<?php
function statistici(float ...$n): array{
    if (!$n) return[];
    $s = 0;
    $min = $max = $n[0];
    $p = 0;
    foreach($n as $x){
        $s += $x;
        if($x < $min)$min = $x;
        if($x > $max)$max = $x;
    }

    $m = $s / count($n);

    foreach($n as $x){
        if($x > $m)$p++;
    }
    return['suma' => $s,'min'=> $min, 'max' => $max,'media' => $m,'peste_medie'=> $p ];
}
echo "<pre>";
var_dump(statistici(10, 5, 20, 15, 80));
echo "</pre>";