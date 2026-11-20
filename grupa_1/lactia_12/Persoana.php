<?php
class Persoana
{
    public function __construct(protected string $nume)
    {}

    public function prezentare(): string
    {
        return 'Persoană: ' . $this->nume;
    }
}
