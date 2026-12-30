<?php
require_once __DIR__ . '/../../config/db.php';

function identificacaoPecaDAL_inserir(int $consumidorId, string $foto, ?string $descricao): int {
    $pdo = Database::getConnection();
    $sql = 'INSERT INTO pedido_identificacao_peca (consumidor_id, foto, descricao, estado)
            VALUES (:cid, :foto, :desc, :estado)';
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':cid'    => $consumidorId,
        ':foto'   => $foto,
        ':desc'   => $descricao,
        ':estado' => 'pendente',
    ]);
    return $ok ? (int) $pdo->lastInsertId() : 0;
}

function identificacaoPecaDAL_listarPorConsumidor(int $consumidorId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT id, foto, descricao, estado, data_pedido
         FROM pedido_identificacao_peca
         WHERE consumidor_id = :cid
         ORDER BY data_pedido DESC'
    );
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
