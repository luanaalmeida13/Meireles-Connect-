<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
INSERT INTO pedido_de_assistencia
(
consumidor_id,
produto_id,
cat_id,
tipo,
descricao_problema,
foto,
estado,
data_abertura,
resumo
)
VALUES
(?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"iiissssss",
$data['consumidor_id'],
$data['produto_id'],
$data['cat_id'],
$data['tipo'],
$data['descricao_problema'],
$data['foto'],
$data['estado'],
$data['data_abertura'],
$data['resumo']
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "id" => $conn->insert_id
]);