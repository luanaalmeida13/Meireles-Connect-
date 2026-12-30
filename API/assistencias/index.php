<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$sql = "SELECT * FROM pedido_de_assistencia";

$result = $conn->query($sql);

$assistencias = [];

while($row = $result->fetch_assoc()){
    $assistencias[] = $row;
}

echo json_encode($assistencias);