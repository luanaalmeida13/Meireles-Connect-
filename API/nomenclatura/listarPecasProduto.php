<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$produtoId = $_GET['produto_id'];

$sql = "
SELECT
p.id,
p.referencia,
p.nome,
p.tipo,
p.marca,
p.preco,
p.foto
FROM peca p

INNER JOIN peca_produto pp
ON pp.peca_id = p.id

WHERE pp.produto_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $produtoId
);

$stmt->execute();

$result = $stmt->get_result();

$pecas = [];

while($row = $result->fetch_assoc()){
    $pecas[] = $row;
}

echo json_encode($pecas);