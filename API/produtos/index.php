<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$sql = "
SELECT
id,
referencia,
nome,
foto,
descricao,
modelo,
categoria,
marca,
eficiencia_energetica,
preco_unitario,
data_fabrico,
validade
FROM produto
";

$result = $conn->query($sql);

$produtos = [];

while($row = $result->fetch_assoc()){
    $produtos[] = $row;
}

echo json_encode($produtos);