<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/bll/faturaIaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    http_response_code(401);
    echo json_encode(['erros' => ['Tens de iniciar sessão para ativar uma garantia.'], 'sucesso' => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['fatura'])) {
    http_response_code(400);
    echo json_encode(['erros' => ['Nenhuma fotografia recebida.'], 'sucesso' => false]);
    exit;
}

$resultado = processarLeituraFatura($_FILES['fatura']);
echo json_encode($resultado);
?>
