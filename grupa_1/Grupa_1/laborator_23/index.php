<?php 
require_once "Produs.php";
require_once "ProdusDigital.php";
require_once "Catalog.php";

$produs1 = new Produs("Telefon", 15000, 2);
$produs2 = new Produs("Tableta", 17000, 7);

echo "Nume: " . $produs1->getNume() . "<br>";
echo "Pret: " . $produs1->getPret() . "<br>";
echo "Stoc: " . $produs1->getStoc() . "<br>";

echo "Valoare stoc: " . $produs1->valoareStoc() . " Lei<br>";

try {
    echo "Pret inainte: " . $produs1->getPret() . "<br>";
    $produs1->aplicaReducere(20);
    echo "Pret dupa: " . $produs1->getPret() . "<br>";
} catch (InvalidArgumentException $e) {
    echo $e->getMessage();
}

echo $produs1->descriere() . "<br>";
echo $produs2->descriere() . "<br>";

$produsDigital = new ProdusDigital("E-book PHP", 598, 14, "PDF");

echo $produsDigital->descriere() . "<br>";
echo $produsDigital->getNume() . "<br>";

$catalog = new Catalog();

$catalog->adauga($produs1);
$catalog->adauga($produs2);

echo $catalog->valoareTotataStoc();