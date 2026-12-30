<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$id = $_GET['id'];

$stmt = $conn->prepare("
SELECT
id,
nome,
email,
telefone,
morada,
data_criacao
FROM utilizador
WHERE id = ?
");

$stmt->bind_param("i",$id);

$stmt->execute();

$result = $stmt->get_result();

echo json_encode(
    $result->fetch_assoc()
);