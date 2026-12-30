<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
INSERT INTO garantia
(
produto_unico_id,
consumidor_id,
data_inicio,
data_fim,
estado,
estado_extensao,
fatura
)
VALUES
(?,?,?,?,?,?,?)
");

$stmt->bind_param(
"iisssss",
$data['produto_unico_id'],
$data['consumidor_id'],
$data['data_inicio'],
$data['data_fim'],
$data['estado'],
$data['estado_extensao'],
$data['fatura']
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "id" => $conn->insert_id
]);