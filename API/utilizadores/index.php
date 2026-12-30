<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$sql = "
SELECT
id,
nome,
email,
telefone,
morada,
data_criacao
FROM utilizador
";

$result = $conn->query($sql);

$utilizadores = [];

while($row = $result->fetch_assoc()){
    $utilizadores[] = $row;
}

echo json_encode($utilizadores);