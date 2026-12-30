<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
INSERT INTO produto
(
referencia,
nome,
foto,
descricao,
modelo,
categoria,
marca,
eficiencia_energetica,
preco_unitario,
data_fabrico,
validade
)
VALUES
(?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"ssssssssdss",
$data['referencia'],
$data['nome'],
$data['foto'],
$data['descricao'],
$data['modelo'],
$data['categoria'],
$data['marca'],
$data['eficiencia_energetica'],
$data['preco_unitario'],
$data['data_fabrico'],
$data['validade']
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "id" => $conn->insert_id
]);