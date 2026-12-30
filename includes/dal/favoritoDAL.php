<?php

require_once __DIR__ . '/../../config/db.php';

function favoritoDAL_adicionar(int $consumidorId, string $tipo, int $itemId): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT IGNORE INTO favorito (consumidor_id, tipo, item_id) VALUES (:cid, :tipo, :iid)'
    );
    return $stmt->execute([':cid' => $consumidorId, ':tipo' => $tipo, ':iid' => $itemId]);
}

function favoritoDAL_remover(int $consumidorId, string $tipo, int $itemId): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'DELETE FROM favorito WHERE consumidor_id = :cid AND tipo = :tipo AND item_id = :iid'
    );
    return $stmt->execute([':cid' => $consumidorId, ':tipo' => $tipo, ':iid' => $itemId]);
}

function favoritoDAL_existe(int $consumidorId, string $tipo, int $itemId): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT 1 FROM favorito WHERE consumidor_id = :cid AND tipo = :tipo AND item_id = :iid LIMIT 1'
    );
    $stmt->execute([':cid' => $consumidorId, ':tipo' => $tipo, ':iid' => $itemId]);
    return (bool) $stmt->fetchColumn();
}

function favoritoDAL_listarProdutos(int $consumidorId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT f.item_id AS id, f.data_criacao, p.nome, p.foto, p.preco_unitario AS preco
              FROM favorito f
              INNER JOIN produto p ON p.id = f.item_id
             WHERE f.consumidor_id = :cid AND f.tipo = 'produto'
             ORDER BY f.data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function favoritoDAL_listarPecas(int $consumidorId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT f.item_id AS id, f.data_criacao, p.nome, p.foto, p.preco
              FROM favorito f
              INNER JOIN peca p ON p.id = f.item_id
             WHERE f.consumidor_id = :cid AND f.tipo = 'peca'
             ORDER BY f.data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function favoritoDAL_listarConsumiveis(int $consumidorId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT f.item_id AS id, f.data_criacao, c.nome, c.foto, c.preco
              FROM favorito f
              INNER JOIN consumivel c ON c.id = f.item_id
             WHERE f.consumidor_id = :cid AND f.tipo = 'consumivel'
             ORDER BY f.data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function favoritoDAL_contar(int $consumidorId): int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM favorito WHERE consumidor_id = :cid');
    $stmt->execute([':cid' => $consumidorId]);
    return (int) $stmt->fetchColumn();
}
?>
