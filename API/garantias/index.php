<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$sql = "
SELECT *
FROM garantia
";

$result = $conn->query($sql);

$garantias = [];

while($row = $result->fetch_assoc()){
    $garantias[] = $row;
}

echo json_encode($garantias);