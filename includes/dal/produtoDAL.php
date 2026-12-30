<?php
require_once __DIR__ . '/../../config/db.php';

function produtoDAL_obterPorModelo(string $modelo): ?array {
    $pdo = Database::getConnection();
    $sql = 'SELECT id, referencia, nome, foto, descricao, modelo, categoria, marca
            FROM produto
            WHERE modelo = :modelo
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':modelo' => $modelo]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}
?>
