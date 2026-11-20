<?php
class Produs
{
    public function __construct(
        public string $nume = 'Necunoscut',
        public float $pret = 0
    ){}

    public function eticheta(): string
    {
        return $this->nume . ' - ' . $this->pret . ' MDL';
    }
}

$produs1 = new Produs();
$produs1->nume = "Telefon Samsung";
$produs1->pret = 19000;

$produs2 = new Produs("Tableta Samsung", 12000.99);
echo $produs2->eticheta() . "<br>";

$produs2->pret = 9999.99;
echo $produs1->eticheta() . "<br>";
echo $produs2->eticheta() . "<br>";