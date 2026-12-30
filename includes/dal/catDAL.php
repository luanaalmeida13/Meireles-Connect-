<?php

require_once __DIR__ . '/../../config/db.php';

function catDAL_listarAssistencias(int $catId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pa.id, pa.consumidor_id, pa.produto_id, pa.cat_id, pa.tipo,
                   pa.descricao_problema, pa.foto, pa.estado, pa.data_abertura, pa.resumo,
                   p.nome AS produto_nome, p.foto AS produto_foto, p.modelo, p.categoria,
                   u.nome AS consumidor_nome, u.telefone AS consumidor_telefone, u.morada AS consumidor_morada
            FROM pedido_de_assistencia pa
            LEFT JOIN produto p ON p.id = pa.produto_id
            LEFT JOIN utilizador u ON u.id = pa.consumidor_id
            WHERE pa.cat_id = :cid
            ORDER BY pa.data_abertura DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $catId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_obterAssistencia(int $id, int $catId): ?array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pa.id, pa.consumidor_id, pa.produto_id, pa.cat_id, pa.tipo,
                   pa.descricao_problema, pa.foto, pa.estado, pa.data_abertura, pa.resumo,
                   p.nome AS produto_nome, p.foto AS produto_foto, p.modelo, p.categoria,
                   u.nome AS consumidor_nome, u.telefone AS consumidor_telefone, u.morada AS consumidor_morada,
                   av.pontuacao AS avaliacao_pontuacao, av.comentario AS avaliacao_comentario, av.data AS avaliacao_data
            FROM pedido_de_assistencia pa
            LEFT JOIN produto p ON p.id = pa.produto_id
            LEFT JOIN utilizador u ON u.id = pa.consumidor_id
            LEFT JOIN avaliacao_pedido av ON av.pedido_id = pa.id
            WHERE pa.id = :id AND pa.cat_id = :cid
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id, ':cid' => $catId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function catDAL_atualizarEstadoAssistencia(int $id, int $catId, string $estado, ?string $resumo): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE pedido_de_assistencia
            SET estado = :estado, resumo = :resumo
          WHERE id = :id AND cat_id = :cid'
    );
    return $stmt->execute([
        ':estado' => $estado,
        ':resumo' => $resumo,
        ':id'     => $id,
        ':cid'    => $catId,
    ]);
}

function catDAL_listarPedidosIdentificacaoPeca(): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pip.id, pip.consumidor_id, pip.foto, pip.descricao, pip.estado,
                   pip.peca_identificada_id, pip.cat_id, pip.resposta, pip.data_pedido,
                   u.nome AS consumidor_nome,
                   pe.nome AS peca_nome, pe.referencia AS peca_referencia,
                   ucat.nome AS cat_nome
            FROM pedido_identificacao_peca pip
            LEFT JOIN utilizador u ON u.id = pip.consumidor_id
            LEFT JOIN peca pe ON pe.id = pip.peca_identificada_id
            LEFT JOIN utilizador ucat ON ucat.id = pip.cat_id
            ORDER BY (pip.estado = "pendente") DESC, pip.data_pedido DESC';
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_obterPedidoIdentificacaoPeca(int $id): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT pip.*, u.nome AS consumidor_nome
         FROM pedido_identificacao_peca pip
         LEFT JOIN utilizador u ON u.id = pip.consumidor_id
         WHERE pip.id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function catDAL_responderIdentificacaoPeca(int $id, int $catId, string $estado, ?int $pecaId, ?string $resposta): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE pedido_identificacao_peca
            SET estado = :estado, peca_identificada_id = :peca_id, cat_id = :cat_id, resposta = :resposta
          WHERE id = :id'
    );
    return $stmt->execute([
        ':estado'   => $estado,
        ':peca_id'  => $pecaId,
        ':cat_id'   => $catId,
        ':resposta' => $resposta,
        ':id'       => $id,
    ]);
}

function catDAL_listarPecas(): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->query('SELECT id, referencia, nome, tipo, marca FROM peca ORDER BY nome ASC');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_listarAvaliacoes(int $catId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT ap.id, ap.pedido_id, ap.pontuacao, ap.comentario, ap.data,
                   u.nome AS consumidor_nome,
                   p.nome AS produto_nome
            FROM avaliacao_pedido ap
            INNER JOIN pedido_de_assistencia pa ON pa.id = ap.pedido_id
            LEFT JOIN utilizador u ON u.id = ap.consumidor_id
            LEFT JOIN produto p ON p.id = pa.produto_id
            WHERE pa.cat_id = :cid
            ORDER BY ap.data DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $catId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_assistenciasPorMes(int $catId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT DATE_FORMAT(data_abertura, '%Y-%m') AS mes, COUNT(*) AS total
            FROM pedido_de_assistencia
            WHERE cat_id = :cid AND estado IN ('concluido', 'fechado')
              AND data_abertura >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY mes
            ORDER BY mes ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $catId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_assistenciasPorEstado(int $catId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT estado, COUNT(*) AS total
         FROM pedido_de_assistencia
         WHERE cat_id = :cid
         GROUP BY estado'
    );
    $stmt->execute([':cid' => $catId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_categoriasMaisFrequentes(int $catId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT p.categoria, COUNT(*) AS total
            FROM pedido_de_assistencia pa
            INNER JOIN produto p ON p.id = pa.produto_id
            WHERE pa.cat_id = :cid AND p.categoria IS NOT NULL
            GROUP BY p.categoria
            ORDER BY total DESC
            LIMIT 6';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $catId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_pecasMaisIdentificadas(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT pe.nome, COUNT(*) AS total
            FROM pedido_identificacao_peca pip
            INNER JOIN peca pe ON pe.id = pip.peca_identificada_id
            WHERE pip.estado = 'identificada'
            GROUP BY pe.nome
            ORDER BY total DESC
            LIMIT 6";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function catDAL_resumoAvaliacoes(int $catId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS total, COALESCE(AVG(ap.pontuacao), 0) AS media
         FROM avaliacao_pedido ap
         INNER JOIN pedido_de_assistencia pa ON pa.id = ap.pedido_id
         WHERE pa.cat_id = :cid'
    );
    $stmt->execute([':cid' => $catId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'media' => 0];
}
?>
