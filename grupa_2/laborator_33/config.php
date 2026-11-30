<?php
    $server = "localhost";
    $user = "root";
    $parola = "";
    $db = "imobiliare_2";

    $connect = mysqli_connect($server, $user, $parola, $db);

    if(!$connect){
        die("Conexiune eronata. " . mysqli_connect_error());
    }

    