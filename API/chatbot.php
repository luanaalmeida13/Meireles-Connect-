<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/bll/chatbotBLL.php';

$entrada = json_decode(file_get_contents('php://input'), true);
if (!is_array($entrada)) {
    http_response_code(400);
    echo json_encode(['erro' => 'Pedido inválido.']);
    exit;
}

$mensagem  = (string) ($entrada['mensagem'] ?? '');
$historico = is_array($entrada['historico'] ?? null) ? $entrada['historico'] : [];

$resultado = chatbotResponder($mensagem, $historico);

if (isset($resultado['erro'])) {
    http_response_code(422);
}

echo json_encode($resultado);
