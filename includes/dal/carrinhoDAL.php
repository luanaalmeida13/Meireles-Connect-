<?php

require_once __DIR__ . '/../../config/db.php';

function carrinhoDAL_obterAtivo(int $consumidorId): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        "SELECT id, consumidor_id, data_criacao, estado, valor_total
           FROM carrinho
          WHERE consumidor_id = :cid AND estado = 'ativo'
          ORDER BY id DESC LIMIT 1"
    );
    $stmt->execute([':cid' => $consumidorId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function carrinhoDAL_obterOuCriarAtivo(int $consumidorId): int {
    $carrinho = carrinhoDAL_obterAtivo($consumidorId);
    if ($carrinho !== null) {
        return (int) $carrinho['id'];
    }
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("INSERT INTO carrinho (consumidor_id, estado, valor_total) VALUES (:cid, 'ativo', 0)");
    $stmt->execute([':cid' => $consumidorId]);
    return (int) $pdo->lastInsertId();
}

function carrinhoDAL_listarProdutos(int $carrinhoId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT cp.produto_id AS id, cp.quantidade, p.nome, p.foto, p.preco_unitario AS preco
              FROM carrinho_produto cp
              INNER JOIN produto p ON p.id = cp.produto_id
             WHERE cp.carrinho_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $carrinhoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function carrinhoDAL_listarPecas(int $carrinhoId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT cp.peca_id AS id, cp.quantidade, p.nome, p.foto, p.preco
              FROM carrinho_peca cp
              INNER JOIN peca p ON p.id = cp.peca_id
             WHERE cp.carrinho_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $carrinhoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function carrinhoDAL_listarConsumiveis(int $carrinhoId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT cc.consumivel_id AS id, cc.quantidade, c.nome, c.foto, c.preco
              FROM carrinho_consumivel cc
              INNER JOIN consumivel c ON c.id = cc.consumivel_id
             WHERE cc.carrinho_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $carrinhoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function carrinhoDAL_tabelaPorTipo(string $tipo): array {
    $mapa = [
        'produto'    => ['tabela' => 'carrinho_produto',    'coluna' => 'produto_id'],
        'peca'       => ['tabela' => 'carrinho_peca',       'coluna' => 'peca_id'],
        'consumivel' => ['tabela' => 'carrinho_consumivel', 'coluna' => 'consumivel_id'],
    ];
    if (!isset($mapa[$tipo])) {
        throw new InvalidArgumentException("Tipo de item de carrinho inválido: $tipo");
    }
    return $mapa[$tipo];
}

function carrinhoDAL_adicionarItem(int $carrinhoId, string $tipo, int $itemId, int $quantidade): bool {
    ['tabela' => $tabela, 'coluna' => $coluna] = carrinhoDAL_tabelaPorTipo($tipo);
    $pdo = Database::getConnection();
    $sql = "INSERT INTO `$tabela` (carrinho_id, `$coluna`, quantidade)
            VALUES (:cid, :iid, :qtd)
            ON DUPLICATE KEY UPDATE quantidade = quantidade + :qtd2";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':cid' => $carrinhoId, ':iid' => $itemId, ':qtd' => $quantidade, ':qtd2' => $quantidade]);
}

function carrinhoDAL_definirQuantidade(int $carrinhoId, string $tipo, int $itemId, int $quantidade): bool {
    ['tabela' => $tabela, 'coluna' => $coluna] = carrinhoDAL_tabelaPorTipo($tipo);
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("UPDATE `$tabela` SET quantidade = :qtd WHERE carrinho_id = :cid AND `$coluna` = :iid");
    return $stmt->execute([':qtd' => $quantidade, ':cid' => $carrinhoId, ':iid' => $itemId]);
}

function carrinhoDAL_removerItem(int $carrinhoId, string $tipo, int $itemId): bool {
    ['tabela' => $tabela, 'coluna' => $coluna] = carrinhoDAL_tabelaPorTipo($tipo);
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("DELETE FROM `$tabela` WHERE carrinho_id = :cid AND `$coluna` = :iid");
    return $stmt->execute([':cid' => $carrinhoId, ':iid' => $itemId]);
}

function carrinhoDAL_atualizarTotal(int $carrinhoId, float $total): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE carrinho SET valor_total = :total WHERE id = :id');
    return $stmt->execute([':total' => $total, ':id' => $carrinhoId]);
}

function carrinhoDAL_marcarConvertido(int $carrinhoId): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("UPDATE carrinho SET estado = 'convertido' WHERE id = :id");
    return $stmt->execute([':id' => $carrinhoId]);
}

function carrinhoDAL_contarItens(int $carrinhoId): int {
    $pdo = Database::getConnection();
    $sql = "SELECT
              (SELECT COALESCE(SUM(quantidade),0) FROM carrinho_produto WHERE carrinho_id = :id1) +
              (SELECT COALESCE(SUM(quantidade),0) FROM carrinho_peca WHERE carrinho_id = :id2) +
              (SELECT COALESCE(SUM(quantidade),0) FROM carrinho_consumivel WHERE carrinho_id = :id3) AS total";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id1' => $carrinhoId, ':id2' => $carrinhoId, ':id3' => $carrinhoId]);
    return (int) ($stmt->fetchColumn() ?: 0);
}
?>
