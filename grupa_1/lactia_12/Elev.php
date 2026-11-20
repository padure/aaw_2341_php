<?php
require_once "Persoana.php";
class Elev extends Persoana{
    public function prezentare(): string
    {
        return 'Elev: ' . $this->nume;
    }
}

$persoana = new Persoana("Ion");
$elev = new Elev("Andrei");

echo $persoana->prezentare() . "<br>";
echo $elev->prezentare() . "<br>";

