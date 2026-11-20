<?php
    require_once "Produs.php";
    
    class ProdusDigital extends Produs{
        public function __construct(
            private string $nume,
            private float $pret,
            private int $stoc,
            private string $format
        ){
            parent::__construct($nume, $pret, $stoc);
        }
    }