<?php declare(strict_types=1);
function analizeazaRezultate(array $note): array{
    $note = array_filter($note,'is_numeric');
    $media = array_sum($note)/count($note);
    $minim = min($note);
    $maxim = max($note);
    $promovate =count(array_filter($note,fn($nota)=>$nota>=5));
    $nepromovate =count($note)-$promovate;
    return [
        "media"=>number_format($media,2),
        "minim"=>$minim,
        "maxim"=>$maxim,
        "promovate"=>$promovate,
        "nepromovate"=>$nepromovate
    ];
}
$note = [8,7,"acb",4,9,3,10];
$rezultat = analizeazaRezultate($note);
echo "Media:". $rezultat["media"]."<br>";
echo "Nota minima:". $rezultat["minim"]."<br>";
echo "Nota maxima:". $rezultat["maxim"]."<br>";
echo "Note promovate:". $rezultat["promovate"]."<br>";
echo "Note nepromovate:". $rezultat["nepromovate"]."<br>";
?>