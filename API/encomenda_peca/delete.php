<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$encomendaId = $_GET['encomenda_id'];
$pecaId = $_GET['peca_id'];

$stmt = $conn->prepare("
DELETE FROM encomenda_peca
WHERE encomenda_id = ?
AND peca_id = ?
");

$stmt->bind_param(
    "ii",
    $encomendaId,
    $pecaId
);

$stmt->execute();

echo json_encode([
    "success" => true
]);