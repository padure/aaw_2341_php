<?php

function sortare ($elevi) {
    usort($elevi,function($a, $b) {
        if ($a["media"] == $b["media"]) {
            return strcmp($a["nume"], $b["nume"]);
        }
        return ( $b["media"] - $a["media"] );
});
return $elevi;
}
$elevi = [
    ["nume" => "Ana", "media" => 8],
    ["nume" => "Ion", "media" => 9],
    ["nume" => "Maria", "media" => 7.9]
];
echo "<pre>";
var_dump(sortare($elevi));
echo "</pre>";