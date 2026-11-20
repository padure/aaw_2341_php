<?php
declare(strict_types=1);
namespace App\Views;
final class Raport
{
    public function genereazaLista(array $orase): string
    { 
        $response = "<ol>";
        if(!count($orase)) return "Lipsa date";
        foreach ($orase as $oras) {
            $response .= "<li>".htmlspecialchars($oras['nume'], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8").", ".
                                htmlspecialchars($oras['regiune'], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8").", ". 
                                htmlspecialchars($oras['populatie'], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"). 
                        "</li>";
        }
        $response .= "</ol>";
        return $response;
    }
    public function genereazaTabel(array $orase): string
    { 
        $response = "<table border=1>";
        $response .= "<thead>";
        $response .= "<tr><th>Oras</th><th>Regiune</th><th>Populatie</th>";
        $response .= "</thead>";
        $response .= "<tbody>";
        foreach ($orase as $oras) {
            $response .= "<tr>";
            $response .= "<td>". $oras['nume'] ."</td>";
            $response .= "<td>". $oras['regiune'] ."</td>";
            $response .= "<td>". $oras['populatie'] ."</td>";
            $response .= "</tr>";
        }
        $response .= "</tbody>";
        $response .= "</table>";
        return $response;
    }
}