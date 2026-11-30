<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $db = "imobiliare";

    $connect = mysqli_connect($server, $user, $password, $db);

    if(!$connect){
        die("Conexiune eronata. " . mysqli_connect_error());
    }
    