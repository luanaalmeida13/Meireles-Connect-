<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
INSERT INTO encomenda_peca
(
encomenda_id,
peca_id,
quantidade,
preco_unitario
)
VALUES
(?,?,?,?)
");

$stmt->bind_param(
    "iiid",
    $data['encomenda_id'],
    $data['peca_id'],
    $data['quantidade'],
    $data['preco_unitario']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);