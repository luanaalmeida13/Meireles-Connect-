<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/bll/faturaIaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    http_response_code(401);
    echo json_encode(['erros' => ['Tens de iniciar sessão para ativar uma garantia.'], 'sucesso' => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['erros' => ['Pedido inválido.'], 'sucesso' => false]);
    exit;
}

$token = trim($_POST['token'] ?? '');
$serie = trim($_POST['numero_de_serie'] ?? '');

$resultado = confirmarGarantiaPorFatura(utilizadorId(), $token, $serie);
echo json_encode($resultado);
?>
