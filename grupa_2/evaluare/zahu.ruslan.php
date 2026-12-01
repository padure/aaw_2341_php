<?php
$elevi = [
    ["nume" => "Ana", "media" => 8.75],
    ["nume" => "Ion", "media" => 9.20],
    ["nume" => "Maria", "media" => 7.90],
    ["nume" => "Victor", "media" => 9.20],
    ["nume" => "Elena", "media" => 8.40]
];

function sorteazaElevi(array $elevi) :array{
    usort($elevi, fn($a ,$b) => $b["media"] <=> $a["media"]);
    return $elevi;
}

foreach (sorteazaElevi ($elevi) as $elev) {
    echo $elev["nume"] . " - " . $elev["media"] . "<br>";
}

