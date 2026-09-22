<?php declare(strict_types=1);
function descriePersoana(string $nume, int $varsta): string{
    return ucfirst(trim($nume)) . " are $varsta ani.";
}

$mesaj = descriePersoana("  ana  ", 17) . "<br>";
echo $mesaj;
$mesaj = descriePersoana("  alina  ", 27);
echo $mesaj;
// Ana are 17 ani.