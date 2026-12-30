<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
UPDATE produto
SET
referencia=?,
nome=?,
foto=?,
descricao=?,
modelo=?,
categoria=?,
marca=?,
eficiencia_energetica=?,
preco_unitario=?,
data_fabrico=?,
validade=?
WHERE id=?
");

$stmt->bind_param(
"ssssssssdssi",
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
$data['validade'],
$data['id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);