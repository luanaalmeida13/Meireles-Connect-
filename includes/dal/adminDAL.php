<?php

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../geo.php';

function adminDAL_listarUtilizadores(?string $tipo = null): array {
    $pdo = Database::getConnection();
    $sql = "SELECT u.id, u.nome, u.email, u.telefone, u.morada, u.ativo, u.data_criacao,
                   CASE
                     WHEN a.utilizador_id IS NOT NULL THEN 'admin'
                     WHEN r.utilizador_id IS NOT NULL THEN 'responsavel'
                     WHEN c.utilizador_id IS NOT NULL THEN 'cat'
                     ELSE 'consumidor'
                   END AS tipo,
                   l.nome AS loja_nome
            FROM utilizador u
            LEFT JOIN administrador a ON a.utilizador_id = u.id
            LEFT JOIN responsavel_loja r ON r.utilizador_id = u.id
            LEFT JOIN loja l ON l.id = r.loja_id
            LEFT JOIN cat c ON c.utilizador_id = u.id
            HAVING (:tipo IS NULL OR tipo = :tipo)
            ORDER BY u.nome ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':tipo' => $tipo]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_obterUtilizador(int $id): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT id, nome, email, telefone, morada, ativo, data_criacao FROM utilizador WHERE id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function adminDAL_atualizarUtilizador(int $id, array $d): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE utilizador SET nome = :nome, email = :email, telefone = :telefone, morada = :morada WHERE id = :id'
    );
    return $stmt->execute([
        ':nome'     => $d['nome'],
        ':email'    => $d['email'],
        ':telefone' => $d['telefone'],
        ':morada'   => $d['morada'],
        ':id'       => $id,
    ]);
}

function adminDAL_definirAtivo(int $id, bool $ativo): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE utilizador SET ativo = :ativo WHERE id = :id');
    return $stmt->execute([':ativo' => $ativo ? 1 : 0, ':id' => $id]);
}

function adminDAL_obterTipoUtilizador(int $id): string {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT 1 FROM administrador WHERE utilizador_id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    if ($stmt->fetchColumn()) return 'admin';

    $stmt = $pdo->prepare('SELECT 1 FROM responsavel_loja WHERE utilizador_id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    if ($stmt->fetchColumn()) return 'responsavel';

    $stmt = $pdo->prepare('SELECT 1 FROM cat WHERE utilizador_id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    if ($stmt->fetchColumn()) return 'cat';

    return 'consumidor';
}

function adminDAL_alterarTipoUtilizador(int $id, string $novoTipo, array $extra = []): bool {
    $pdo = Database::getConnection();
    try {
        $pdo->beginTransaction();

        $pdo->prepare('DELETE FROM responsavel_loja WHERE utilizador_id = :id')->execute([':id' => $id]);
        $pdo->prepare('DELETE FROM cat WHERE utilizador_id = :id')->execute([':id' => $id]);
        $pdo->prepare('DELETE FROM consumidor WHERE utilizador_id = :id')->execute([':id' => $id]);

        if ($novoTipo === 'responsavel') {
            $stmt = $pdo->prepare('INSERT INTO responsavel_loja (utilizador_id, loja_id) VALUES (:id, :loja)');
            $stmt->execute([':id' => $id, ':loja' => $extra['loja_id']]);
        } elseif ($novoTipo === 'cat') {
            $stmt = $pdo->prepare('INSERT INTO cat (utilizador_id) VALUES (:id)');
            $stmt->execute([':id' => $id]);
            adminDAL_renomearCatPelaCidade($id);
        } else {
            $pdo->prepare('INSERT INTO consumidor (utilizador_id) VALUES (:id)')->execute([':id' => $id]);
        }

        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}

function adminDAL_renomearCatPelaCidade(int $id): void {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT morada FROM utilizador WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $morada = $stmt->fetchColumn();
    if (!$morada) {
        return;
    }

    $cidade = geo_extrairNomeCidade((string) $morada);
    if ($cidade === null) {
        return;
    }

    $slugCidade = preg_replace('/[^a-z0-9]/', '', geo_normalizarTexto($cidade));
    $pdo->prepare('UPDATE utilizador SET nome = :nome, email = :email WHERE id = :id')
        ->execute([
            ':nome'  => 'CAT ' . $cidade,
            ':email' => 'cat.' . $slugCidade . '@cat.meireles.pt',
            ':id'    => $id,
        ]);
}

function adminDAL_listarPermissoes(): array {
    $pdo = Database::getConnection();
    return $pdo->query('SELECT codigo, nome, descricao FROM permissao ORDER BY nome ASC')->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_obterMatrizPermissoes(): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->query('SELECT tipo_utilizador, permissao_codigo FROM tipo_permissao');
    $matriz = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $matriz[$linha['tipo_utilizador']][] = $linha['permissao_codigo'];
    }
    return $matriz;
}

function adminDAL_definirPermissoesTipo(string $tipo, array $codigos): bool {
    $pdo = Database::getConnection();
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('DELETE FROM tipo_permissao WHERE tipo_utilizador = :tipo');
        $stmt->execute([':tipo' => $tipo]);

        if (!empty($codigos)) {
            $stmt = $pdo->prepare(
                'INSERT INTO tipo_permissao (tipo_utilizador, permissao_codigo) VALUES (:tipo, :codigo)'
            );
            foreach ($codigos as $codigo) {
                $stmt->execute([':tipo' => $tipo, ':codigo' => $codigo]);
            }
        }
        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}

function adminDAL_listarProdutos(): array {
    $pdo = Database::getConnection();
    return $pdo->query('SELECT * FROM produto ORDER BY nome ASC')->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_obterProduto(int $id): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT * FROM produto WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function adminDAL_guardarProduto(?int $id, array $d): bool {
    $pdo = Database::getConnection();
    if ($id) {
        $stmt = $pdo->prepare(
            'UPDATE produto SET referencia=:ref, nome=:nome, descricao=:desc, modelo=:modelo,
                    categoria=:categoria, marca=:marca, eficiencia_energetica=:eficiencia,
                    preco_unitario=:preco, foto=:foto
              WHERE id=:id'
        );
        $d['id'] = $id;
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO produto (referencia, nome, descricao, modelo, categoria, marca, eficiencia_energetica, preco_unitario, foto)
             VALUES (:ref, :nome, :desc, :modelo, :categoria, :marca, :eficiencia, :preco, :foto)'
        );
    }
    return $stmt->execute([
        ':ref'        => $d['referencia'] ?: null,
        ':nome'       => $d['nome'],
        ':desc'       => $d['descricao'] ?: null,
        ':modelo'     => $d['modelo'] ?: null,
        ':categoria'  => $d['categoria'] ?: null,
        ':marca'      => $d['marca'] ?: null,
        ':eficiencia' => $d['eficiencia_energetica'] ?: null,
        ':preco'      => $d['preco_unitario'],
        ':foto'       => $d['foto'] ?: null,
    ] + (isset($d['id']) ? [':id' => $d['id']] : []));
}

function adminDAL_removerProduto(int $id): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('DELETE FROM produto WHERE id = :id');
    return $stmt->execute([':id' => $id]);
}

function adminDAL_listarPecasCompleto(): array {
    $pdo = Database::getConnection();
    return $pdo->query('SELECT * FROM peca ORDER BY nome ASC')->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_obterPeca(int $id): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT * FROM peca WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function adminDAL_guardarPeca(?int $id, array $d): bool {
    $pdo = Database::getConnection();
    if ($id) {
        $stmt = $pdo->prepare(
            'UPDATE peca SET referencia=:ref, nome=:nome, tipo=:tipo, marca=:marca, preco=:preco, foto=:foto WHERE id=:id'
        );
        $params = [':id' => $id];
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO peca (referencia, nome, tipo, marca, preco, foto) VALUES (:ref, :nome, :tipo, :marca, :preco, :foto)'
        );
        $params = [];
    }
    return $stmt->execute($params + [
        ':ref'   => $d['referencia'] ?: null,
        ':nome'  => $d['nome'],
        ':tipo'  => $d['tipo'],
        ':marca' => $d['marca'] ?: null,
        ':preco' => $d['preco'],
        ':foto'  => $d['foto'] ?: null,
    ]);
}

function adminDAL_removerPeca(int $id): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('DELETE FROM peca WHERE id = :id');
    return $stmt->execute([':id' => $id]);
}

function adminDAL_listarConsumiveis(): array {
    $pdo = Database::getConnection();
    return $pdo->query('SELECT * FROM consumivel ORDER BY nome ASC')->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_obterConsumivel(int $id): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT * FROM consumivel WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function adminDAL_guardarConsumivel(?int $id, array $d): bool {
    $pdo = Database::getConnection();
    if ($id) {
        $stmt = $pdo->prepare('UPDATE consumivel SET nome=:nome, tipo=:tipo, descricao=:desc, preco=:preco, foto=:foto WHERE id=:id');
        $params = [':id' => $id];
    } else {
        $stmt = $pdo->prepare('INSERT INTO consumivel (nome, tipo, descricao, preco, foto) VALUES (:nome, :tipo, :desc, :preco, :foto)');
        $params = [];
    }
    return $stmt->execute($params + [
        ':nome'  => $d['nome'],
        ':tipo'  => $d['tipo'] ?: null,
        ':desc'  => $d['descricao'] ?: null,
        ':preco' => $d['preco'],
        ':foto'  => $d['foto'] ?: null,
    ]);
}

function adminDAL_removerConsumivel(int $id): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('DELETE FROM consumivel WHERE id = :id');
    return $stmt->execute([':id' => $id]);
}

function adminDAL_listarCompatibilidades(): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pc.peca_original_id, pc.peca_substituta_id, pc.observacoes,
                   po.nome AS original_nome, ps.nome AS substituta_nome
            FROM peca_compativel pc
            INNER JOIN peca po ON po.id = pc.peca_original_id
            INNER JOIN peca ps ON ps.id = pc.peca_substituta_id
            ORDER BY po.nome ASC';
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_adicionarCompatibilidade(int $original, int $substituta, ?string $obs): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO peca_compativel (peca_original_id, peca_substituta_id, observacoes) VALUES (:o, :s, :obs)'
    );
    return $stmt->execute([':o' => $original, ':s' => $substituta, ':obs' => $obs]);
}

function adminDAL_removerCompatibilidade(int $original, int $substituta): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'DELETE FROM peca_compativel WHERE peca_original_id = :o AND peca_substituta_id = :s'
    );
    return $stmt->execute([':o' => $original, ':s' => $substituta]);
}

function adminDAL_listarConteudosApoio(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT 'produto' AS origem, ca.id, ca.produto_id AS alvo_id, p.nome AS alvo_nome, ca.titulo, ca.conteudo
            FROM conteudo_de_apoio_produto ca INNER JOIN produto p ON p.id = ca.produto_id
            UNION ALL
            SELECT 'peca' AS origem, ca.id, ca.peca_id AS alvo_id, pe.nome AS alvo_nome, ca.titulo, ca.conteudo
            FROM conteudo_de_apoio_peca ca INNER JOIN peca pe ON pe.id = ca.peca_id
            ORDER BY titulo ASC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_adicionarConteudoApoio(string $origem, int $alvoId, string $titulo, ?string $conteudo): bool {
    $pdo = Database::getConnection();
    $tabela = $origem === 'produto' ? 'conteudo_de_apoio_produto' : 'conteudo_de_apoio_peca';
    $coluna = $origem === 'produto' ? 'produto_id' : 'peca_id';
    $stmt = $pdo->prepare("INSERT INTO $tabela ($coluna, titulo, conteudo) VALUES (:alvo, :titulo, :conteudo)");
    return $stmt->execute([':alvo' => $alvoId, ':titulo' => $titulo, ':conteudo' => $conteudo]);
}

function adminDAL_removerConteudoApoio(string $origem, int $id): bool {
    $pdo = Database::getConnection();
    $tabela = $origem === 'produto' ? 'conteudo_de_apoio_produto' : 'conteudo_de_apoio_peca';
    $stmt = $pdo->prepare("DELETE FROM $tabela WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

function adminDAL_listarAssistencias(array $filtros = []): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pa.*, p.nome AS produto_nome, u.nome AS consumidor_nome, ucat.nome AS cat_nome
            FROM pedido_de_assistencia pa
            LEFT JOIN produto p ON p.id = pa.produto_id
            LEFT JOIN utilizador u ON u.id = pa.consumidor_id
            LEFT JOIN utilizador ucat ON ucat.id = pa.cat_id
            WHERE 1=1';
    $params = [];
    if (!empty($filtros['estado'])) {
        $sql .= ' AND pa.estado = :estado';
        $params[':estado'] = $filtros['estado'];
    }
    if (!empty($filtros['cat_id'])) {
        $sql .= ' AND pa.cat_id = :cat_id';
        $params[':cat_id'] = $filtros['cat_id'];
    }
    $sql .= ' ORDER BY pa.data_abertura DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_obterAssistencia(int $id): ?array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pa.*, p.nome AS produto_nome, u.nome AS consumidor_nome, u.telefone AS consumidor_telefone,
                   u.morada AS consumidor_morada, ucat.nome AS cat_nome, ucat.morada AS cat_morada,
                   av.pontuacao AS avaliacao_pontuacao, av.comentario AS avaliacao_comentario, av.data AS avaliacao_data
            FROM pedido_de_assistencia pa
            LEFT JOIN produto p ON p.id = pa.produto_id
            LEFT JOIN utilizador u ON u.id = pa.consumidor_id
            LEFT JOIN utilizador ucat ON ucat.id = pa.cat_id
            LEFT JOIN avaliacao_pedido av ON av.pedido_id = pa.id
            WHERE pa.id = :id LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function adminDAL_atribuirCat(int $pedidoId, ?int $catId): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE pedido_de_assistencia SET cat_id = :cat WHERE id = :id');
    return $stmt->execute([':cat' => $catId, ':id' => $pedidoId]);
}

function adminDAL_listarCats(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT u.id, u.nome FROM utilizador u INNER JOIN cat c ON c.utilizador_id = u.id WHERE u.ativo = 1 ORDER BY u.nome";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_listarEncomendas(array $filtros = []): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT e.*, u.nome AS consumidor_nome, l.nome AS loja_nome
            FROM encomenda e
            LEFT JOIN utilizador u ON u.id = e.consumidor_id
            LEFT JOIN loja l ON l.id = e.loja_id
            WHERE 1=1';
    $params = [];
    if (!empty($filtros['estado'])) {
        $sql .= ' AND e.estado = :estado';
        $params[':estado'] = $filtros['estado'];
    }
    if (!empty($filtros['loja_id'])) {
        $sql .= ' AND e.loja_id = :loja_id';
        $params[':loja_id'] = $filtros['loja_id'];
    }
    $sql .= ' ORDER BY e.data_de_criacao DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_listarLojas(): array {
    $pdo = Database::getConnection();
    return $pdo->query('SELECT * FROM loja ORDER BY nome ASC')->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_listarGarantias(array $filtros = []): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT g.*, pu.numero_de_serie, p.nome AS produto_nome, u.nome AS consumidor_nome
            FROM garantia g
            INNER JOIN produto_unico pu ON pu.id = g.produto_unico_id
            INNER JOIN produto p ON p.id = pu.produto_id
            LEFT JOIN utilizador u ON u.id = g.consumidor_id
            WHERE 1=1';
    $params = [];
    if (!empty($filtros['estado'])) {
        $sql .= ' AND g.estado = :estado';
        $params[':estado'] = $filtros['estado'];
    }
    $sql .= ' ORDER BY g.data_inicio DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_definirEstadoGarantia(int $id, string $estado): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE garantia SET estado = :estado WHERE id = :id');
    return $stmt->execute([':estado' => $estado, ':id' => $id]);
}

function adminDAL_listarIdentificacoesPeca(): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT pip.*, u.nome AS consumidor_nome, pe.nome AS peca_nome, ucat.nome AS cat_nome
            FROM pedido_identificacao_peca pip
            LEFT JOIN utilizador u ON u.id = pip.consumidor_id
            LEFT JOIN peca pe ON pe.id = pip.peca_identificada_id
            LEFT JOIN utilizador ucat ON ucat.id = pip.cat_id
            ORDER BY pip.data_pedido DESC';
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_receitaPorMes(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT DATE_FORMAT(data_de_criacao, '%Y-%m') AS mes, SUM(valor_total) AS total, COUNT(*) AS encomendas
            FROM encomenda
            WHERE estado <> 'cancelada' AND data_de_criacao BETWEEN :inicio AND :fim
            GROUP BY mes ORDER BY mes ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_resumoEncomendas(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT COUNT(*) AS total, COALESCE(SUM(valor_total),0) AS receita, COALESCE(AVG(valor_total),0) AS ticket_medio
            FROM encomenda WHERE estado <> 'cancelada' AND data_de_criacao BETWEEN :inicio AND :fim";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'receita' => 0, 'ticket_medio' => 0];
}

function adminDAL_encomendasPorEstado(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT estado, COUNT(*) AS total FROM encomenda
            WHERE data_de_criacao BETWEEN :inicio AND :fim GROUP BY estado";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_encomendasPorLoja(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT l.nome AS loja, COUNT(e.id) AS total, COALESCE(SUM(e.valor_total),0) AS receita
            FROM encomenda e INNER JOIN loja l ON l.id = e.loja_id
            WHERE e.estado <> 'cancelada' AND e.data_de_criacao BETWEEN :inicio AND :fim
            GROUP BY l.id ORDER BY receita DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_receitaPorCategoria(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT p.categoria, COALESCE(SUM(ep.quantidade * ep.preco_unitario),0) AS receita
            FROM encomenda_produto ep
            INNER JOIN produto p ON p.id = ep.produto_id
            INNER JOIN encomenda e ON e.id = ep.encomenda_id
            WHERE e.estado <> 'cancelada' AND e.data_de_criacao BETWEEN :inicio AND :fim
            GROUP BY p.categoria ORDER BY receita DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_receitaPorMarca(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT p.marca, COALESCE(SUM(ep.quantidade * ep.preco_unitario),0) AS receita
            FROM encomenda_produto ep
            INNER JOIN produto p ON p.id = ep.produto_id
            INNER JOIN encomenda e ON e.id = ep.encomenda_id
            WHERE e.estado <> 'cancelada' AND e.data_de_criacao BETWEEN :inicio AND :fim
            GROUP BY p.marca ORDER BY receita DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_receitaPorCanalPagamento(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT mp.tipo AS canal, COALESCE(SUM(pg.valor),0) AS receita
            FROM pagamento pg
            INNER JOIN metodo_de_pagamento mp ON mp.id = pg.metodo_id
            WHERE pg.estado = 'pago' AND pg.data_pagamento BETWEEN :inicio AND :fim
            GROUP BY mp.tipo ORDER BY receita DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_assistenciasPorEstadoGlobal(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT estado, COUNT(*) AS total FROM pedido_de_assistencia
            WHERE data_abertura BETWEEN :inicio AND :fim GROUP BY estado";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_assistenciasAbertasFechadasPorMes(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT DATE_FORMAT(data_abertura, '%Y-%m') AS mes,
                   SUM(estado IN ('concluido','fechado')) AS fechados,
                   SUM(estado NOT IN ('concluido','fechado')) AS abertos
            FROM pedido_de_assistencia
            WHERE data_abertura BETWEEN :inicio AND :fim
            GROUP BY mes ORDER BY mes ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_tempoResolucaoPorCat(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT u.nome AS cat_nome,
                   AVG(TIMESTAMPDIFF(HOUR, pa.data_abertura, pa.data_conclusao)) AS horas_media,
                   COUNT(*) AS total
            FROM pedido_de_assistencia pa
            INNER JOIN utilizador u ON u.id = pa.cat_id
            WHERE pa.data_conclusao IS NOT NULL AND pa.data_abertura BETWEEN :inicio AND :fim
            GROUP BY pa.cat_id ORDER BY horas_media ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_distribuicaoGeograficaClientes(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT
              TRIM(SUBSTRING_INDEX(morada, ',', -1)) AS regiao,
              COUNT(*) AS total
            FROM utilizador u INNER JOIN consumidor c ON c.utilizador_id = u.id
            WHERE morada IS NOT NULL AND morada <> ''
            GROUP BY regiao ORDER BY total DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_distribuicaoGeograficaAssistencias(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT
              TRIM(SUBSTRING_INDEX(u.morada, ',', -1)) AS regiao,
              COUNT(*) AS total
            FROM pedido_de_assistencia pa INNER JOIN utilizador u ON u.id = pa.consumidor_id
            WHERE u.morada IS NOT NULL AND u.morada <> ''
            GROUP BY regiao ORDER BY total DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_tempoMedioAtivacaoGarantia(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT AVG(DATEDIFF(g.data_inicio, pu.data_venda)) AS dias_media
            FROM garantia g INNER JOIN produto_unico pu ON pu.id = g.produto_unico_id
            WHERE pu.data_venda IS NOT NULL";
    $stmt = $pdo->query($sql);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['dias_media' => null];
}

function adminDAL_topPecasMaisEncomendadas(int $limite = 8): array {
    $pdo = Database::getConnection();
    $sql = "SELECT pe.nome, SUM(ep.quantidade) AS total
            FROM encomenda_peca ep INNER JOIN peca pe ON pe.id = ep.peca_id
            GROUP BY pe.id ORDER BY total DESC LIMIT :lim";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_taxaRupturaStock(): array {
    $pdo = Database::getConnection();
    $pecas = $pdo->query(
        "SELECT COUNT(*) AS total, SUM(quantidade_disponivel = 0) AS rutura FROM stock_peca"
    )->fetch(PDO::FETCH_ASSOC);
    $produtos = $pdo->query(
        "SELECT COUNT(*) AS total, SUM(quantidade_disponivel = 0) AS rutura FROM stock_produto"
    )->fetch(PDO::FETCH_ASSOC);
    return ['pecas' => $pecas, 'produtos' => $produtos];
}

function adminDAL_novosConsumidoresPorMes(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT DATE_FORMAT(data_registo, '%Y-%m') AS mes, COUNT(*) AS total
            FROM consumidor WHERE data_registo BETWEEN :inicio AND :fim
            GROUP BY mes ORDER BY mes ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_avaliacoesMedias(): array {
    $pdo = Database::getConnection();
    $produto = $pdo->query('SELECT COALESCE(AVG(pontuacao),0) AS media, COUNT(*) AS total FROM avaliacao_produto')->fetch(PDO::FETCH_ASSOC);
    $pedido  = $pdo->query('SELECT COALESCE(AVG(pontuacao),0) AS media, COUNT(*) AS total FROM avaliacao_pedido')->fetch(PDO::FETCH_ASSOC);
    return ['produto' => $produto, 'pedido' => $pedido];
}

function adminDAL_taxaConversaoCarrinho(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT estado, COUNT(*) AS total FROM carrinho GROUP BY estado";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_valorExtensoesGarantia(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT COUNT(*) AS total, COALESCE(SUM(ed.preco),0) AS receita
            FROM extensao_garantia eg INNER JOIN extensao_disponivel ed ON ed.id = eg.extensao_disponivel_id
            INNER JOIN garantia g ON g.id = eg.garantia_id
            WHERE g.data_inicio BETWEEN :inicio AND :fim";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'receita' => 0];
}

function adminDAL_topProdutosPorReceita(string $inicio, string $fim, int $limite = 5): array {
    $pdo = Database::getConnection();
    $sql = "SELECT p.nome, SUM(ep.quantidade * ep.preco_unitario) AS receita
            FROM encomenda_produto ep
            INNER JOIN produto p ON p.id = ep.produto_id
            INNER JOIN encomenda e ON e.id = ep.encomenda_id
            WHERE e.estado <> 'cancelada' AND e.data_de_criacao BETWEEN :inicio AND :fim
            GROUP BY p.id ORDER BY receita DESC LIMIT :lim";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':inicio', $inicio);
    $stmt->bindValue(':fim', $fim);
    $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_cliquesPorProduto(string $inicio, string $fim, int $limite = 10): array {
    $pdo = Database::getConnection();
    $sql = "SELECT p.nome, COUNT(*) AS total_cliques
            FROM produto_clique pc
            INNER JOIN produto p ON p.id = pc.produto_id
            WHERE pc.data_clique BETWEEN :inicio AND :fim
            GROUP BY p.id ORDER BY total_cliques DESC LIMIT :lim";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':inicio', $inicio);
    $stmt->bindValue(':fim', $fim . ' 23:59:59');
    $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_pedidosAssistenciaPorEncomenda(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $stmtE = $pdo->prepare("SELECT COUNT(*) FROM encomenda WHERE estado <> 'cancelada' AND data_de_criacao BETWEEN :i AND :f");
    $stmtE->execute([':i' => $inicio, ':f' => $fim]);
    $totalEncomendas = (int) $stmtE->fetchColumn();

    $stmtA = $pdo->prepare("SELECT COUNT(*) FROM pedido_de_assistencia WHERE data_abertura BETWEEN :i AND :f");
    $stmtA->execute([':i' => $inicio, ':f' => $fim]);
    $totalAssistencias = (int) $stmtA->fetchColumn();

    return ['encomendas' => $totalEncomendas, 'assistencias' => $totalAssistencias];
}

function adminDAL_vendasPorCategoriaEMes(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT DATE_FORMAT(e.data_de_criacao, '%Y-%m') AS mes, COALESCE(p.categoria, 'Sem categoria') AS categoria, SUM(ep.quantidade) AS total
            FROM encomenda_produto ep
            INNER JOIN produto p ON p.id = ep.produto_id
            INNER JOIN encomenda e ON e.id = ep.encomenda_id
            WHERE e.estado <> 'cancelada' AND e.data_de_criacao BETWEEN :inicio AND :fim
            GROUP BY mes, p.categoria ORDER BY mes ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_assistenciaPorTipoECategoria(string $inicio, string $fim): array {
    $pdo = Database::getConnection();
    $sql = "SELECT pa.tipo, COALESCE(p.categoria, 'Sem categoria') AS categoria, COUNT(*) AS total
            FROM pedido_de_assistencia pa
            INNER JOIN produto p ON p.id = pa.produto_id
            WHERE pa.data_abertura BETWEEN :inicio AND :fim
            GROUP BY pa.tipo, p.categoria ORDER BY categoria ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':inicio' => $inicio, ':fim' => $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminDAL_avaliacaoMediaPorCategoria(): array {
    $pdo = Database::getConnection();
    $sql = "SELECT COALESCE(p.categoria, 'Sem categoria') AS categoria, AVG(ap.pontuacao) AS media, COUNT(*) AS total
            FROM avaliacao_produto ap
            INNER JOIN produto p ON p.id = ap.produto_id
            GROUP BY p.categoria ORDER BY media DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
?>
