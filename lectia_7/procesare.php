<?php
    // $nume = $_GET['oras'];
    // $populatie = $_GET['populatie'];
    // var_dump($nume, $populatie);
    // die();
    echo "<pre>";
    var_dump($_POST);
    echo "</pre>";

    $numeOras = $_POST["oras"];
    $numeOras = trim($numeOras);
    $numeOras = strtolower($numeOras);
    $numeOras = str_ireplace(" ", "_", $numeOras);
    // if(!is_dir($numeOras)){
    //     mkdir($numeOras);
    // }
    // header('location:index.php');