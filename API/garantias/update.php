<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
UPDATE garantia
SET
produto_unico_id=?,
consumidor_id=?,
data_inicio=?,
data_fim=?,
estado=?,
estado_extensao=?,
fatura=?
WHERE id=?
");

$stmt->bind_param(
"iisssssi",
$data['produto_unico_id'],
$data['consumidor_id'],
$data['data_inicio'],
$data['data_fim'],
$data['estado'],
$data['estado_extensao'],
$data['fatura'],
$data['id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);