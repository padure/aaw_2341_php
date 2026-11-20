<?php
require dirname(__DIR__) . '/vendor/autoload.php';
// Importați clasele cu use, creați obiectele și
use App\Data\OraseRepository;
use App\Views\Raport;

$oraseResository = new OraseRepository();
$orase = $oraseResository->obtineOrase();

// integrați în pagină HTML rezultatele metodelor.

$raport = new Raport();

echo $raport->genereazaLista($orase);
echo $raport->genereazaTabel($orase);