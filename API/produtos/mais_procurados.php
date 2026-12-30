<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/dal/catalogoDAL.php';

$limite = isset($_GET['limite']) ? (int) $_GET['limite'] : 4;
echo json_encode(CatalogoDAL::getProdutosMaisProcurados($limite));
