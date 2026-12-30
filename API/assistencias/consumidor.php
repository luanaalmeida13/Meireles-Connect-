<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$consumidorId = $_GET['consumidor_id'];

$stmt = $conn->prepare("
SELECT *
FROM pedido_de_assistencia
WHERE consumidor_id = ?
");

$stmt->bind_param("i",$consumidorId);

$stmt->execute();

$result = $stmt->get_result();

$dados = [];

while($row = $result->fetch_assoc()){
    $dados[] = $row;
}

echo json_encode($dados);