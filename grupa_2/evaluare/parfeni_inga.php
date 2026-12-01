<?php

$text = " Limbajul PHP este simplu ";
$curat = trim($text);

echo "Sirul dupa trim: " . $curat . "<br>";
echo "Lungimea sirului este: " .strlen($curat) . "<br>";
echo "Sirul cu majuscule: " .strtoupper($curat) . "<br>";
echo "Inlocuirea cuvantului simplu cu usor" . str_replace("simplu", "usor", $curat)."<br>";
echo "Pozitia primului PHP " .strpos($curat, "PHP")."<br>";
?>