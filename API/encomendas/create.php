<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
INSERT INTO encomenda
(
consumidor_id,
loja_id,
metodo_id,
data_de_criacao,
estado,
valor_total
)
VALUES
(?,?,?,?,?,?)
");

$stmt->bind_param(
"iiissd",
$data['consumidor_id'],
$data['loja_id'],
$data['metodo_id'],
$data['data_de_criacao'],
$data['estado'],
$data['valor_total']
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "id" => $conn->insert_id
]);