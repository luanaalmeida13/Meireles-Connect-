<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$sql = "
SELECT
id,
referencia,
nome,
tipo,
marca,
preco,
foto
FROM peca
";

$result = $conn->query($sql);

$pecas = [];

while($row = $result->fetch_assoc()){
    $pecas[] = $row;
}

echo json_encode($pecas);