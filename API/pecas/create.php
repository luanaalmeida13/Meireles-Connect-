<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
INSERT INTO peca
(
referencia,
nome,
tipo,
marca,
preco,
foto
)
VALUES
(?,?,?,?,?,?)
");

$stmt->bind_param(
"ssssds",
$data['referencia'],
$data['nome'],
$data['tipo'],
$data['marca'],
$data['preco'],
$data['foto']
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "id" => $conn->insert_id
]);