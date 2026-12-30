<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$id = $_GET['id'];

$stmt = $conn->prepare("
DELETE FROM garantia
WHERE id = ?
");

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

echo json_encode([
    "success" => true
]);