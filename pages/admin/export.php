<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$tipo = $_GET['tipo'] ?? '';
$filtros = [
    'estado'  => $_GET['estado']  ?? null,
    'loja_id' => $_GET['loja_id'] ?? null,
    'cat_id'  => $_GET['cat_id']  ?? null,
];

$csv = gerarCsv($tipo, array_filter($filtros, fn($v) => $v !== null && $v !== ''));

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $tipo . '_' . date('Y-m-d') . '.csv"');
header('Content-Length: ' . strlen($csv));
echo $csv;
