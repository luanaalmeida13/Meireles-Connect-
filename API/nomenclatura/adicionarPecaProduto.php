<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
INSERT INTO peca_produto
(
produto_id,
peca_id
)
VALUES
(?,?)
");

$stmt->bind_param(
    "ii",
    $data['produto_id'],
    $data['peca_id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);