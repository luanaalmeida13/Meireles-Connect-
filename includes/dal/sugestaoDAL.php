<?php

require_once __DIR__ . '/../../config/db.php';

function sugestaoDAL_inserir(int $consumidorId, string $mensagem): int {
    $pdo = Database::getConnection();
    $sql = 'INSERT INTO sugestao (consumidor_id, mensagem) VALUES (:cid, :msg)';
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([':cid' => $consumidorId, ':msg' => $mensagem]);
    return $ok ? (int) $pdo->lastInsertId() : 0;
}

function sugestaoDAL_listarPorConsumidor(int $consumidorId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT id, mensagem, data_criacao FROM sugestao
         WHERE consumidor_id = :cid ORDER BY data_criacao DESC'
    );
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function sugestaoDAL_listarTodas(): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT s.id, s.mensagem, s.data_criacao, u.nome AS consumidor_nome, u.email AS consumidor_email
            FROM sugestao s
            LEFT JOIN utilizador u ON u.id = s.consumidor_id
            ORDER BY s.data_criacao DESC';
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
?>
