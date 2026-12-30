<?php

require_once __DIR__ . '/../../config/db.php';

function avaliacaoDAL_obterDoConsumidor(int $consumidorId, int $produtoId): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT id, consumidor_id, produto_id, pontuacao, comentario, data
                            FROM avaliacao_produto WHERE consumidor_id = :cid AND produto_id = :pid LIMIT 1');
    $stmt->execute([':cid' => $consumidorId, ':pid' => $produtoId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function avaliacaoDAL_inserirProduto(int $consumidorId, int $produtoId, int $pontuacao, ?string $comentario): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('INSERT INTO avaliacao_produto (consumidor_id, produto_id, pontuacao, comentario) VALUES (:cid, :pid, :pont, :com)');
    return $stmt->execute([':cid' => $consumidorId, ':pid' => $produtoId, ':pont' => $pontuacao, ':com' => $comentario]);
}

function avaliacaoDAL_listarPorProduto(int $produtoId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT ap.id, ap.pontuacao, ap.comentario, ap.data, u.nome AS consumidor_nome
            FROM avaliacao_produto ap
            LEFT JOIN utilizador u ON u.id = ap.consumidor_id
            WHERE ap.produto_id = :pid
            ORDER BY ap.data DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $produtoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function avaliacaoDAL_resumoPorProduto(int $produtoId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT COUNT(*) AS total, COALESCE(AVG(pontuacao), 0) AS media
                            FROM avaliacao_produto WHERE produto_id = :pid');
    $stmt->execute([':pid' => $produtoId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'media' => 0];
}
?>
