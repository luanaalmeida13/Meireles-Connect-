<?php
require_once __DIR__ . '/../../config/db.php';

function pedidoAssistenciaDAL_listarPorConsumidor(int $consumidorId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pa.id, pa.consumidor_id, pa.produto_id, pa.cat_id, pa.tipo,
                   pa.descricao_problema, pa.foto, pa.estado, pa.data_abertura, pa.resumo,
                   p.nome AS produto_nome, p.foto AS produto_foto, p.modelo,
                   u.nome AS cat_nome
            FROM pedido_de_assistencia pa
            LEFT JOIN produto p ON p.id = pa.produto_id
            LEFT JOIN utilizador u ON u.id = pa.cat_id
            WHERE pa.consumidor_id = :cid
            ORDER BY pa.data_abertura DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function pedidoAssistenciaDAL_obterPorId(int $id, int $consumidorId): ?array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pa.id, pa.consumidor_id, pa.produto_id, pa.cat_id, pa.tipo,
                   pa.descricao_problema, pa.foto, pa.estado, pa.data_abertura, pa.resumo,
                   p.nome AS produto_nome, p.foto AS produto_foto, p.modelo,
                   u.nome AS cat_nome,
                   av.pontuacao AS avaliacao_pontuacao, av.comentario AS avaliacao_comentario, av.data AS avaliacao_data
            FROM pedido_de_assistencia pa
            LEFT JOIN produto p ON p.id = pa.produto_id
            LEFT JOIN utilizador u ON u.id = pa.cat_id
            LEFT JOIN avaliacao_pedido av ON av.pedido_id = pa.id
            WHERE pa.id = :id AND pa.consumidor_id = :cid
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id, ':cid' => $consumidorId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function pedidoAssistenciaDAL_inserir(array $d): int {
    $pdo = Database::getConnection();
    $sql = 'INSERT INTO pedido_de_assistencia
                (consumidor_id, produto_id, tipo, descricao_problema, foto, estado)
            VALUES
                (:cid, :pid, :tipo, :desc, :foto, :estado)';
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':cid'   => $d['consumidor_id'],
        ':pid'   => $d['produto_id'],
        ':tipo'  => $d['tipo'],
        ':desc'  => $d['descricao_problema'],
        ':foto'  => $d['foto'],
        ':estado'=> $d['estado'],
    ]);
    return $ok ? (int) $pdo->lastInsertId() : 0;
}

function pedidoAssistenciaDAL_listarProdutosDoConsumidor(int $consumidorId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT DISTINCT p.id, p.nome, p.modelo
            FROM garantia g
            INNER JOIN produto_unico pu ON pu.id = g.produto_unico_id
            INNER JOIN produto p ON p.id = pu.produto_id
            WHERE g.consumidor_id = :cid
            ORDER BY p.nome ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function pedidoAssistenciaDAL_obterAvaliacao(int $pedidoId): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT id, pedido_id, pontuacao, comentario, data FROM avaliacao_pedido WHERE pedido_id = :pid LIMIT 1');
    $stmt->execute([':pid' => $pedidoId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function pedidoAssistenciaDAL_inserirAvaliacao(int $consumidorId, int $pedidoId, int $pontuacao, ?string $comentario): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('INSERT INTO avaliacao_pedido (consumidor_id, pedido_id, pontuacao, comentario) VALUES (:cid, :pid, :pont, :com)');
    return $stmt->execute([':cid' => $consumidorId, ':pid' => $pedidoId, ':pont' => $pontuacao, ':com' => $comentario]);
}
?>
