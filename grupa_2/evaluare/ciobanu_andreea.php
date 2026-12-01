<?php
$suma=0;
for($i=1;$i<=30;$i++){
    if($i%3==0)
        {
            continue;
        }
        $suma+=$i;
        echo $i . " ";

        if($suma>50)
            {
                break;
            }

           
}
 echo "Suma finala este:" . $suma;
?>