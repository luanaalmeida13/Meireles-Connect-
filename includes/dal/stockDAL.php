<?php

require_once __DIR__ . '/../../config/db.php';

function stockDAL_listarLojas(): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->query('SELECT id, nome, localizacao, contacto, horario_funcionamento FROM loja');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function stockDAL_lojasComStockProduto(int $produtoId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT sp.loja_id, sp.quantidade_disponivel, l.nome, l.localizacao
              FROM stock_produto sp
              INNER JOIN loja l ON l.id = sp.loja_id
             WHERE sp.produto_id = :pid AND sp.quantidade_disponivel > 0
             ORDER BY sp.quantidade_disponivel DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $produtoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function stockDAL_lojasComStockPeca(int $pecaId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT sp.loja_id, sp.quantidade_disponivel, l.nome, l.localizacao
              FROM stock_peca sp
              INNER JOIN loja l ON l.id = sp.loja_id
             WHERE sp.peca_id = :pid AND sp.quantidade_disponivel > 0
             ORDER BY sp.quantidade_disponivel DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $pecaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function stockDAL_totalStockProduto(int $produtoId): int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantidade_disponivel), 0) FROM stock_produto WHERE produto_id = :pid');
    $stmt->execute([':pid' => $produtoId]);
    return (int) $stmt->fetchColumn();
}

function stockDAL_totalStockPeca(int $pecaId): int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantidade_disponivel), 0) FROM stock_peca WHERE peca_id = :pid');
    $stmt->execute([':pid' => $pecaId]);
    return (int) $stmt->fetchColumn();
}

function stockDAL_totalStock(string $tipo, int $itemId): ?int {
    return match ($tipo) {
        'produto' => stockDAL_totalStockProduto($itemId),
        'peca'    => stockDAL_totalStockPeca($itemId),
        default   => null,
    };
}

function stockDAL_removerStockProduto(int $lojaId, int $produtoId, int $quantidade): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE stock_produto
            SET quantidade_disponivel = quantidade_disponivel - :qtd
          WHERE loja_id = :lid AND produto_id = :pid AND quantidade_disponivel >= :qtd2'
    );
    $stmt->execute([':qtd' => $quantidade, ':lid' => $lojaId, ':pid' => $produtoId, ':qtd2' => $quantidade]);
    return $stmt->rowCount() > 0;
}

function stockDAL_removerStockPeca(int $lojaId, int $pecaId, int $quantidade): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE stock_peca
            SET quantidade_disponivel = quantidade_disponivel - :qtd
          WHERE loja_id = :lid AND peca_id = :pid AND quantidade_disponivel >= :qtd2'
    );
    $stmt->execute([':qtd' => $quantidade, ':lid' => $lojaId, ':pid' => $pecaId, ':qtd2' => $quantidade]);
    return $stmt->rowCount() > 0;
}
?>
