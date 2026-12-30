<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$sql = "SELECT * FROM encomenda";

$result = $conn->query($sql);

$encomendas = [];

while($row = $result->fetch_assoc()){
    $encomendas[] = $row;
}

echo json_encode($encomendas);