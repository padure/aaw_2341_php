<?php
function verificaNota($nota){
    if($nota == 10){
        echo "Excelent";
    }elseif($nota < 5){
        echo"Insuficient";
    } elseif($nota == 5){
        echo"Suficient";
    } elseif($nota == 6 || $nota == 7){
        echo"Bine";
    } elseif($nota == 8 || $nota == 9){
        echo"Foarte bine";
    }else {
        echo"Nota invalida";
    }
   

    }
 $valoriTest = [4,7,11];

    foreach($valoriTest as $nota){
        echo"Pentru nota $nota";
        verificaNota($nota) . "<br>";
}
?>