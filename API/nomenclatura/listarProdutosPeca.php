<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$pecaId = $_GET['peca_id'];

$sql = "
SELECT
p.id,
p.referencia,
p.nome,
p.modelo,
p.categoria
FROM produto p

INNER JOIN peca_produto pp
ON pp.produto_id = p.id

WHERE pp.peca_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $pecaId
);

$stmt->execute();

$result = $stmt->get_result();

$produtos = [];

while($row = $result->fetch_assoc()){
    $produtos[] = $row;
}

echo json_encode($produtos);