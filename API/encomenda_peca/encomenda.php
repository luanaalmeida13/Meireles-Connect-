<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$encomendaId = $_GET['encomenda_id'];

$sql = "
SELECT
ep.encomenda_id,
ep.quantidade,
ep.preco_unitario,

p.id,
p.referencia,
p.nome,
p.tipo,
p.marca,
p.preco,
p.foto

FROM encomenda_peca ep

INNER JOIN peca p
ON p.id = ep.peca_id

WHERE ep.encomenda_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $encomendaId
);

$stmt->execute();

$result = $stmt->get_result();

$dados = [];

while($row = $result->fetch_assoc()){
    $dados[] = $row;
}

echo json_encode($dados);