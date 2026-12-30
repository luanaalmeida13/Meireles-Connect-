<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$estado = $_GET['estado'];

$stmt = $conn->prepare("
SELECT *
FROM pedido_de_assistencia
WHERE estado = ?
");

$stmt->bind_param("s",$estado);

$stmt->execute();

$result = $stmt->get_result();

$dados = [];

while($row = $result->fetch_assoc()){
    $dados[] = $row;
}

echo json_encode($dados);