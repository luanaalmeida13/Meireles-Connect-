<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
UPDATE peca
SET
referencia=?,
nome=?,
tipo=?,
marca=?,
preco=?,
foto=?
WHERE id=?
");

$stmt->bind_param(
"ssssdsi",
$data['referencia'],
$data['nome'],
$data['tipo'],
$data['marca'],
$data['preco'],
$data['foto'],
$data['id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);