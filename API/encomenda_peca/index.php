<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$sql = "
SELECT *
FROM encomenda_peca
";

$result = $conn->query($sql);

$dados = [];

while($row = $result->fetch_assoc()){
    $dados[] = $row;
}

echo json_encode($dados);