<?php

require_once __DIR__ . '/../../config/db.php';

function subscricaoDAL_obterPorConsumidor(int $consumidorId): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT id, consumidor_id, periodicidade, estado, proxima_entrega
         FROM subscricao_de_consumiveis
         WHERE consumidor_id = :cid
         ORDER BY id DESC
         LIMIT 1'
    );
    $stmt->execute([':cid' => $consumidorId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function subscricaoDAL_criar(int $consumidorId, string $periodicidade, string $proximaEntrega): int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        "INSERT INTO subscricao_de_consumiveis (consumidor_id, periodicidade, estado, proxima_entrega)
         VALUES (:cid, :periodicidade, 'ativa', :proxima)"
    );
    $ok = $stmt->execute([
        ':cid'          => $consumidorId,
        ':periodicidade'=> $periodicidade,
        ':proxima'      => $proximaEntrega,
    ]);
    return $ok ? (int) $pdo->lastInsertId() : 0;
}

function subscricaoDAL_atualizarEstado(int $subscricaoId, int $consumidorId, string $estado): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE subscricao_de_consumiveis
            SET estado = :estado
          WHERE id = :id AND consumidor_id = :cid'
    );
    $stmt->execute([':estado' => $estado, ':id' => $subscricaoId, ':cid' => $consumidorId]);
    return $stmt->rowCount() > 0;
}

function subscricaoDAL_listarItens(int $subscricaoId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT sc.consumivel_id, sc.quantidade, c.nome, c.tipo, c.preco, c.foto
         FROM consumivel_subscricao sc
         INNER JOIN consumivel c ON c.id = sc.consumivel_id
         WHERE sc.subscricao_id = :sid
         ORDER BY c.nome ASC'
    );
    $stmt->execute([':sid' => $subscricaoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function subscricaoDAL_adicionarItem(int $subscricaoId, int $consumivelId, int $quantidade): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO consumivel_subscricao (subscricao_id, consumivel_id, quantidade)
         VALUES (:sid, :cons, :qtd)
         ON DUPLICATE KEY UPDATE quantidade = quantidade + :qtd2'
    );
    return $stmt->execute([
        ':sid' => $subscricaoId, ':cons' => $consumivelId, ':qtd' => $quantidade, ':qtd2' => $quantidade,
    ]);
}

function subscricaoDAL_removerItem(int $subscricaoId, int $consumivelId): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'DELETE FROM consumivel_subscricao WHERE subscricao_id = :sid AND consumivel_id = :cons'
    );
    $stmt->execute([':sid' => $subscricaoId, ':cons' => $consumivelId]);
    return $stmt->rowCount() > 0;
}

function subscricaoDAL_listarConsumiveisDisponiveis(): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->query('SELECT id, nome, tipo, preco, foto FROM consumivel ORDER BY nome ASC');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
