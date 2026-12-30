<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/bll/identificacaoIaBLL.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['foto'])) {
    http_response_code(400);
    echo json_encode(['erros' => ['Nenhuma foto recebida.'], 'sucesso' => false]);
    exit;
}

$resultado = identificarModeloEListarPecas($_FILES['foto']);
echo json_encode($resultado);
?>
