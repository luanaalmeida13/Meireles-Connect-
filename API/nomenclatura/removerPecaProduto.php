<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$produtoId = $_GET['produto_id'];
$pecaId = $_GET['peca_id'];

$stmt = $conn->prepare("
DELETE FROM peca_produto
WHERE produto_id = ?
AND peca_id = ?
");

$stmt->bind_param(
    "ii",
    $produtoId,
    $pecaId
);

$stmt->execute();

echo json_encode([
    "success" => true
]);