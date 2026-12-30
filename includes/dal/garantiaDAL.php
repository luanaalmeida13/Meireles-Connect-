<?php

require_once __DIR__ . '/../../config/db.php';

function garantiaDAL_listarPorConsumidor(int $consumidorId): array {
    $pdo = Database::getConnection();

    $sql = 'SELECT
                g.id                AS garantia_id,
                g.data_inicio,
                g.data_fim,
                g.estado_extensao,
                g.estado            AS estado_garantia_bd,
                g.fatura,
                pu.id               AS produto_unico_id,
                pu.numero_de_serie,
                p.id                AS produto_id,
                p.nome              AS produto_nome,
                p.foto              AS produto_foto,
                p.modelo,
                p.categoria,
                p.marca,
                p.eficiencia_energetica,
                p.preco_unitario
            FROM garantia g
            INNER JOIN produto_unico pu ON pu.id = g.produto_unico_id
            INNER JOIN produto p        ON p.id = pu.produto_id
            WHERE g.consumidor_id = :cid
            ORDER BY g.data_fim DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function garantiaDAL_obterProdutoUnicoPorSerie(string $numeroSerie): ?array {
    $pdo = Database::getConnection();
    $sql = 'SELECT
                pu.id            AS produto_unico_id,
                pu.numero_de_serie,
                pu.data_venda,
                p.nome           AS produto_nome,
                p.modelo,
                p.marca,
                p.categoria
            FROM produto_unico pu
            INNER JOIN produto p ON p.id = pu.produto_id
            WHERE pu.numero_de_serie = :ns
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':ns' => $numeroSerie]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function garantiaDAL_existeParaProdutoUnico(int $produtoUnicoId): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT 1 FROM garantia WHERE produto_unico_id = :id LIMIT 1');
    $stmt->execute([':id' => $produtoUnicoId]);
    return (bool) $stmt->fetchColumn();
}

function garantiaDAL_inserir(array $d): int {
    $pdo = Database::getConnection();
    $sql = 'INSERT INTO garantia
                (produto_unico_id, consumidor_id, data_inicio, data_fim,
                 estado, estado_extensao, fatura)
            VALUES
                (:pu, :cons, :ini, :fim, :estado, :ext, :fatura)';
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':pu'     => $d['produto_unico_id'],
        ':cons'   => $d['consumidor_id'],
        ':ini'    => $d['data_inicio'],
        ':fim'    => $d['data_fim'],
        ':estado' => $d['estado'],
        ':ext'    => $d['estado_extensao'],
        ':fatura' => $d['fatura'],
    ]);
    return $ok ? (int) $pdo->lastInsertId() : 0;
}

function garantiaDAL_pedirExtensao(int $garantiaId, int $consumidorId): bool {
    $pdo = Database::getConnection();
    $sql = "UPDATE garantia
               SET estado_extensao = 'pedida'
             WHERE id = :id
               AND consumidor_id = :cons
               AND estado_extensao = 'sem_extensao'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $garantiaId, ':cons' => $consumidorId]);
    return $stmt->rowCount() > 0;
}

function garantiaDAL_cancelarExtensao(int $garantiaId, int $consumidorId): bool {
    $pdo = Database::getConnection();
    $sql = "UPDATE garantia
               SET estado_extensao = 'sem_extensao'
             WHERE id = :id
               AND consumidor_id = :cons
               AND estado_extensao = 'pedida'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $garantiaId, ':cons' => $consumidorId]);
    return $stmt->rowCount() > 0;
}

function garantiaDAL_listarExtensoesDisponiveis(): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->query("SELECT id, duracao_anos, preco FROM extensao_disponivel WHERE estado = 'ativa' ORDER BY duracao_anos ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function garantiaDAL_obterParaExtensao(int $garantiaId, int $consumidorId): ?array {
    $pdo = Database::getConnection();
    $sql = "SELECT g.id, g.estado, g.estado_extensao, p.nome AS produto_nome, p.modelo
            FROM garantia g
            INNER JOIN produto_unico pu ON pu.id = g.produto_unico_id
            INNER JOIN produto p        ON p.id  = pu.produto_id
            WHERE g.id = :id
              AND g.consumidor_id = :cons
              AND g.estado != 'expirada'
              AND g.estado != 'rejeitada'
              AND g.estado_extensao = 'sem_extensao'
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $garantiaId, ':cons' => $consumidorId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function garantiaDAL_registarExtensao(int $garantiaId, int $extensaoDisponivelId): bool {
    $pdo = Database::getConnection();
    try {
        $pdo->beginTransaction();

        $ins = $pdo->prepare("INSERT INTO extensao_garantia (garantia_id, extensao_disponivel_id) VALUES (:gid, :eid)");
        $ins->execute([':gid' => $garantiaId, ':eid' => $extensaoDisponivelId]);

        $upd = $pdo->prepare("UPDATE garantia SET estado_extensao = 'pedida' WHERE id = :id");
        $upd->execute([':id' => $garantiaId]);

        $pdo->commit();
        return true;
    } catch (\Exception $e) {
        $pdo->rollBack();
        return false;
    }
}
?>