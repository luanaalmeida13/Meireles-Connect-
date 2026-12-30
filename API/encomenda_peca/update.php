<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
UPDATE encomenda_peca
SET
quantidade=?,
preco_unitario=?
WHERE encomenda_id=?
AND peca_id=?
");

$stmt->bind_param(
    "idii",
    $data['quantidade'],
    $data['preco_unitario'],
    $data['encomenda_id'],
    $data['peca_id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);