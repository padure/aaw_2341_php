<?php
class Contor
{
    private int $valoare = 0;
    public function incrementeaza(): void
    {
        $this->valoare++;
    }
    public function multiple(int $nr): void {
        $this->valoare += $nr;
    }
    
    public function getValoare(): int
    {
        return $this->valoare;
    }
}

$cont1 = new Contor();
$cont1->incrementeaza();
$cont1->multiple(5);
echo $cont1->getValoare();