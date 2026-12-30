<?php

require_once __DIR__ . '/../../config/db.php';

function encomendaDAL_listarPorConsumidor(int $consumidorId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT id, consumidor_id, loja_id, metodo_id, data_de_criacao, estado, valor_total
            FROM encomenda
            WHERE consumidor_id = :cid
            ORDER BY data_de_criacao DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function encomendaDAL_obterPorId(int $encomendaId, int $consumidorId): ?array {
    $pdo = Database::getConnection();
    $sql = 'SELECT e.id, e.consumidor_id, e.loja_id, e.metodo_id, e.data_de_criacao, e.estado,
                   e.data_transito, e.valor_total,
                   u.morada AS consumidor_morada,
                   l.nome AS loja_nome, l.localizacao AS loja_localizacao,
                   l.latitude AS loja_latitude, l.longitude AS loja_longitude
            FROM encomenda e
            INNER JOIN utilizador u ON u.id = e.consumidor_id
            LEFT JOIN loja l ON l.id = e.loja_id
            WHERE e.id = :id AND e.consumidor_id = :cid
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $encomendaId, ':cid' => $consumidorId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function encomendaDAL_listarProdutos(int $encomendaId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT ep.produto_id, ep.quantidade, ep.preco_unitario,
                   p.nome AS produto_nome, p.foto AS produto_foto
            FROM encomenda_produto ep
            INNER JOIN produto p ON p.id = ep.produto_id
            WHERE ep.encomenda_id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $encomendaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function encomendaDAL_listarPecas(int $encomendaId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT ep.peca_id, ep.quantidade, ep.preco_unitario,
                   pc.nome AS peca_nome, pc.foto AS peca_foto
            FROM encomenda_peca ep
            INNER JOIN peca pc ON pc.id = ep.peca_id
            WHERE ep.encomenda_id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $encomendaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function encomendaDAL_criar(int $consumidorId, ?int $lojaId, int $metodoId, float $valorTotal): int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        "INSERT INTO encomenda (consumidor_id, loja_id, metodo_id, estado, valor_total)
         VALUES (:cid, :lid, :mid, 'processamento', :valor)"
    );
    $stmt->execute([
        ':cid'   => $consumidorId,
        ':lid'   => $lojaId,
        ':mid'   => $metodoId,
        ':valor' => $valorTotal,
    ]);
    return (int) $pdo->lastInsertId();
}

function encomendaDAL_inserirProduto(int $encomendaId, int $produtoId, int $quantidade, float $precoUnitario): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO encomenda_produto (encomenda_id, produto_id, quantidade, preco_unitario)
         VALUES (:eid, :pid, :qtd, :preco)'
    );
    return $stmt->execute([':eid' => $encomendaId, ':pid' => $produtoId, ':qtd' => $quantidade, ':preco' => $precoUnitario]);
}

function encomendaDAL_inserirPeca(int $encomendaId, int $pecaId, int $quantidade, float $precoUnitario): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO encomenda_peca (encomenda_id, peca_id, quantidade, preco_unitario)
         VALUES (:eid, :pid, :qtd, :preco)'
    );
    return $stmt->execute([':eid' => $encomendaId, ':pid' => $pecaId, ':qtd' => $quantidade, ':preco' => $precoUnitario]);
}

function encomendaDAL_inserirConsumivel(int $encomendaId, int $consumivelId, int $quantidade, float $precoUnitario): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO encomenda_consumivel (encomenda_id, consumivel_id, quantidade, preco_unitario)
         VALUES (:eid, :cid, :qtd, :preco)'
    );
    return $stmt->execute([':eid' => $encomendaId, ':cid' => $consumivelId, ':qtd' => $quantidade, ':preco' => $precoUnitario]);
}

function encomendaDAL_listarEmTransito(): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT e.id, e.consumidor_id, e.loja_id, e.data_de_criacao, e.estado, e.data_transito,
                   u.nome AS consumidor_nome, u.email AS consumidor_email, u.morada AS consumidor_morada,
                   l.nome AS loja_nome, l.latitude AS loja_latitude, l.longitude AS loja_longitude
            FROM encomenda e
            INNER JOIN utilizador u ON u.id = e.consumidor_id
            LEFT JOIN loja l ON l.id = e.loja_id
            WHERE e.estado = \'transito\'';
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function encomendaDAL_cancelar(int $encomendaId, int $consumidorId): bool {
    $pdo = Database::getConnection();
    $sql = "UPDATE encomenda
               SET estado = 'cancelada'
             WHERE id = :id
               AND consumidor_id = :cid
               AND estado NOT IN ('entregue', 'cancelada')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $encomendaId, ':cid' => $consumidorId]);
    return $stmt->rowCount() > 0;
}
?>
