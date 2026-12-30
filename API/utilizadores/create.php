<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$passwordHash = password_hash(
    $data['password'],
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare("
INSERT INTO utilizador
(
nome,
email,
password,
telefone,
morada,
data_criacao
)
VALUES
(?,?,?,?,?,NOW())
");

$stmt->bind_param(
"sssss",
$data['nome'],
$data['email'],
$passwordHash,
$data['telefone'],
$data['morada']
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "id" => $conn->insert_id
]);