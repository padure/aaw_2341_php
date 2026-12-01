<?php declare(strict_types=1);
function proceseazaProduse(array$produse, callable $conditie): array{
    $valoareaTotal = 0;
    foreach($produse as $produs){
        if($conditie($produs)) continue;
        $valoareaTotal += ($produs["pret"] * $produs["stoc"]);
    }
    return ["valoarea_totala" => $valoareaTotal];
}
$produse = [
    ["nume"=> "Leptop", "pret" => 3000, "stoc" => 5],
    ["nume"=> "Mouse", "pret" => 150, "stoc" => 1],
    ["nume"=> "Tastatura", "pret" => 250, "stoc" => 1],
];
$rezultat = proceseazaProduse( $produse, function($produs){return $produs["stoc"]<=0;});
echo "<pre>";
var_dump($rezultat);
echo "</pre>";