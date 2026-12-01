<?php
function proceseazaProduse(array $produse, callable $conditie): float{
    $valori=0;
    foreach($produse as $produs){
        if($conditie($produs)){
          $valori+=$produs['pret']*$produs['stoc'];
        }
    }
    return $valori;
}
$produse=[
['nume'=>'Laptop','pret'=>20000,'stoc'=>2],
['nume'=>'Mouse','pret'=>200,'stoc'=>3],
['nume'=>'Tastatura','pret'=>300,'stoc'=>4]
];
echo "Valoarea stocului" . proceseazaProduse($produse,fn($p)=>$p['pret']>1000);
?>