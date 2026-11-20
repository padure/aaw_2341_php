<?php
    require_once "Produs.php";
    require_once "ProdusDigital.php";
    
    $produs1 = new Produs("Telefon", 12000, 5);
    $produs2 = new Produs("Boxa", 2000, 4);
    $produs3 = new Produs("Laptop", 22000, 3);

    echo $produs1->getNume() . "<br>";
    echo "Pretul: " . $produs1->getPret() . "<br>";
    echo $produs1->getStoc() . "<br>";


    echo "Valoare stoc: " . $produs1->valoareStoc() . "<br>"; 
    $produs1->aplicaReducere(20);

    echo "Pretul dupa reducere: " . $produs1->getPret() . "<br>";

    echo $produs1->descriere() . "<br>";


    $produsDigital = new ProdusDigital("Book", 120, 4, "PDF");

    echo $produsDigital->descriere() . "<br>";
