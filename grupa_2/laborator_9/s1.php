<?php declare(strict_types=1);

function descriePersoana(string $nume, int $varsta): string{
    return ucfirst(trim($nume) ) . " are $varsta ani.";
}

echo descriePersoana("   ion    ", 29) . "<br>";
echo descriePersoana("   andrei    ", 19) . "<br>";
echo descriePersoana("   iulia    ", 54) . "<br>";