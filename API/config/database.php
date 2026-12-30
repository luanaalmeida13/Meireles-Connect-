<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "meireles_connect";

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database
);

if($conn->connect_error){
    die("Erro na ligação: " . $conn->connect_error);
}

$conn->set_charset("utf8");