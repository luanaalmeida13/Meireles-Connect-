<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
UPDATE pedido_de_assistencia
SET
consumidor_id=?,
produto_id=?,
cat_id=?,
tipo=?,
descricao_problema=?,
foto=?,
estado=?,
data_abertura=?,
resumo=?
WHERE id=?
");

$stmt->bind_param(
"iiissssssi",
$data['consumidor_id'],
$data['produto_id'],
$data['cat_id'],
$data['tipo'],
$data['descricao_problema'],
$data['foto'],
$data['estado'],
$data['data_abertura'],
$data['resumo'],
$data['id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);