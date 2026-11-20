<?php
declare(strict_types=1);
namespace App\Data;
final class OraseRepository
{
    public function obtineOrase(): array
    {
        return [
            ["nume" => "Cahul", "regiune" => "Sud", "populatie" => "32000"],
            ["nume" => "Chisinau", "regiune" => "Centru", "populatie" => "650000"],
            ["nume" => "Balti", "regiune" => "Nord", "populatie" => "100000"],
            ["nume" => "Comrat", "regiune" => "Sud", "populatie" => "23000"],
        ];
    }
}