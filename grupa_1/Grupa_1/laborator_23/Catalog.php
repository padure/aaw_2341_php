<?php
require_once "Produs.php";
class Catalog{
    private array $lista = [];

    public function adauga(Produs $produs){
        $this->lista[] = $produs;
    }

    public function valoareTotataStoc(){
        return array_reduce($this->lista, function($acc, $item){
            $acc += ($item->stoc * $item->pret);    
        return $acc;
        }, 0);
    }
}