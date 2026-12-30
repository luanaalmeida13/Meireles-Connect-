<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
UPDATE encomenda
SET
consumidor_id=?,
loja_id=?,
metodo_id=?,
data_de_criacao=?,
estado=?,
valor_total=?
WHERE id=?
");

$stmt->bind_param(
"iiissdi",
$data['consumidor_id'],
$data['loja_id'],
$data['metodo_id'],
$data['data_de_criacao'],
$data['estado'],
$data['valor_total'],
$data['id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);