<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$stmt = $conn->prepare("
UPDATE utilizador
SET
nome=?,
email=?,
telefone=?,
morada=?
WHERE id=?
");

$stmt->bind_param(
"ssssi",
$data['nome'],
$data['email'],
$data['telefone'],
$data['morada'],
$data['id']
);

$stmt->execute();

echo json_encode([
    "success" => true
]);