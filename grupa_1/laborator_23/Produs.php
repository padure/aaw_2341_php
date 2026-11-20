<?php
require_once "Descriptibil.php";
class Produs implements Descriptibil
{
    public function __construct(
        private string $nume,
        private float $pret,
        private int $stoc
    ) {
        if (trim($nume) === '' || $pret < 0 || $stoc < 0) {
            throw new InvalidArgumentException('Date invalide.');
        }
    }

    public function getNume(): string
    {
        return $this->nume;
    }
    public function getPret(): float
    {
        return $this->pret;
    }
    public function getStoc(): int
    {
        return $this->stoc;
    }

    public function valoareStoc(): float
    {
        // calculați pret * stoc
        return $this->pret * $this->stoc;
    }

    public function aplicaReducere(float $procent): void
    {
        // verificați intervalul [0, 100]
        if($procent < 0 || $procent > 100) {
            throw new InvalidArgumentException('Valoare procent invalid.');
        }
        // actualizați prețul
        $this->pret -= ($this->pret * $procent/100);
    }

    public function descriere():string{
        return "Produsul: " . $this->nume . ", " . $this->pret . ", " . $this->stoc;
    }
}
