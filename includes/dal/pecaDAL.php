<?php
require_once __DIR__ . '/../../config/db.php';

function pecaDAL_listarPorProdutoId(int $produtoId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT p.id, p.referencia, p.nome, p.tipo, p.marca, p.preco, p.foto
            FROM peca p
            INNER JOIN peca_produto pp ON pp.peca_id = p.id
            WHERE pp.produto_id = :produto_id
            ORDER BY p.nome';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':produto_id' => $produtoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
