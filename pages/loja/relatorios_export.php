<?php
require_once '../../includes/bll/lojaBLL.php';

if (!sessaoIniciada() || !ehTipo('responsavel')) {
    header('Location: ../login.php');
    exit;
}

$lojaId = obterLojaIdDoResponsavel(utilizadorId());
if ($lojaId === null) {
    header('Location: ../login.php');
    exit;
}

$dias = (int) ($_GET['dias'] ?? 30);
if (!array_key_exists($dias, LOJA_PERIODOS)) {
    $dias = 30;
}

$csv = gerarCsvRelatorioLoja($lojaId, $dias);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="relatorio_loja_' . $dias . 'd_' . date('Y-m-d') . '.csv"');
header('Content-Length: ' . strlen($csv));
echo $csv;
