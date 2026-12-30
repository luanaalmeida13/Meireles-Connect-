<?php
require_once __DIR__ . '/../../config/db.php';

function lojaDAL_obterLojaIdDoResponsavel(int $utilizadorId): ?int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT loja_id FROM responsavel_loja WHERE utilizador_id = :id LIMIT 1');
    $stmt->execute([':id' => $utilizadorId]);
    $valor = $stmt->fetchColumn();
    return $valor === false ? null : (int) $valor;
}

function lojaDAL_listarTodas(): array {
    $pdo = Database::getConnection();
    return $pdo->query('SELECT id, nome, localizacao, contacto, horario_funcionamento FROM loja ORDER BY nome ASC')->fetchAll(PDO::FETCH_ASSOC);
}

function lojaDAL_obterLoja(int $lojaId): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT id, nome, localizacao, contacto, horario_funcionamento FROM loja WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $lojaId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function lojaDAL_listarEncomendas(int $lojaId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT e.id, e.consumidor_id, e.loja_id, e.metodo_id, e.data_de_criacao, e.estado, e.valor_total,
                   u.nome AS consumidor_nome, u.email AS consumidor_email
            FROM encomenda e
            INNER JOIN utilizador u ON u.id = e.consumidor_id
            WHERE e.loja_id = :lid
            ORDER BY e.data_de_criacao DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':lid' => $lojaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function lojaDAL_obterEncomenda(int $encomendaId, int $lojaId): ?array {
    $pdo = Database::getConnection();
    $sql = 'SELECT e.id, e.consumidor_id, e.loja_id, e.metodo_id, e.data_de_criacao, e.estado, e.valor_total,
                   u.nome AS consumidor_nome, u.email AS consumidor_email, u.telefone AS consumidor_telefone,
                   pg.estado AS pagamento_estado
            FROM encomenda e
            INNER JOIN utilizador u ON u.id = e.consumidor_id
            LEFT JOIN pagamento pg ON pg.encomenda_id = e.id
            WHERE e.id = :id AND e.loja_id = :lid
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $encomendaId, ':lid' => $lojaId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function lojaDAL_listarProdutosEncomenda(int $encomendaId): array {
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

function lojaDAL_listarPecasEncomenda(int $encomendaId): array {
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

function lojaDAL_atualizarEstadoEncomenda(int $encomendaId, int $lojaId, string $estado): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE encomenda SET estado = :estado WHERE id = :id AND loja_id = :lid');
    $stmt->execute([':estado' => $estado, ':id' => $encomendaId, ':lid' => $lojaId]);
    return $stmt->rowCount() > 0;
}

function lojaDAL_marcarDataTransito(int $encomendaId, int $lojaId): void {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE encomenda SET data_transito = NOW() WHERE id = :id AND loja_id = :lid AND data_transito IS NULL');
    $stmt->execute([':id' => $encomendaId, ':lid' => $lojaId]);
}

function lojaDAL_numeroSerieExiste(string $numeroSerie): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT 1 FROM produto_unico WHERE numero_de_serie = :ns LIMIT 1');
    $stmt->execute([':ns' => $numeroSerie]);
    return (bool) $stmt->fetchColumn();
}

function lojaDAL_registarProdutoUnico(int $produtoId, string $numeroSerie, string $dataVenda): int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('INSERT INTO produto_unico (produto_id, numero_de_serie, data_venda) VALUES (:pid, :ns, :dv)');
    $stmt->execute([':pid' => $produtoId, ':ns' => $numeroSerie, ':dv' => $dataVenda]);
    return (int) $pdo->lastInsertId();
}

function lojaDAL_registarGarantia(int $produtoUnicoId, int $consumidorId, string $dataInicio, string $dataFim): int {
    $pdo = Database::getConnection();
    $sql = "INSERT INTO garantia (produto_unico_id, consumidor_id, data_inicio, data_fim, estado, estado_extensao, fatura)
            VALUES (:pu, :cons, :ini, :fim, 'ativa', 'sem_extensao', NULL)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pu' => $produtoUnicoId, ':cons' => $consumidorId, ':ini' => $dataInicio, ':fim' => $dataFim]);
    return (int) $pdo->lastInsertId();
}

function lojaDAL_listarStockProdutos(int $lojaId): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT p.id AS produto_id, p.nome, p.referencia, p.modelo, p.categoria, p.foto,
                   COALESCE(sp.quantidade_disponivel, 0) AS quantidade_disponivel
            FROM produto p
            LEFT JOIN stock_produto sp ON sp.produto_id = p.id AND sp.loja_id = :lid
            ORDER BY p.nome ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':lid' => $lojaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function lojaDAL_listarStockBaixoRegistado(int $lojaId, int $limite): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT p.id AS produto_id, p.nome, p.referencia, p.modelo, p.categoria, p.foto,
                   sp.quantidade_disponivel
            FROM stock_produto sp
            INNER JOIN produto p ON p.id = sp.produto_id
            WHERE sp.loja_id = :lid AND sp.quantidade_disponivel <= :limite
            ORDER BY p.nome ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lid', $lojaId, PDO::PARAM_INT);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function lojaDAL_adicionarStockProduto(int $lojaId, int $produtoId, int $quantidade): bool {
    $pdo = Database::getConnection();
    $sql = 'INSERT INTO stock_produto (loja_id, produto_id, quantidade_disponivel)
            VALUES (:lid, :pid, :qtd)
            ON DUPLICATE KEY UPDATE quantidade_disponivel = quantidade_disponivel + :qtd2';
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':lid' => $lojaId, ':pid' => $produtoId, ':qtd' => $quantidade, ':qtd2' => $quantidade]);
}

function lojaDAL_volumeEncomendas(int $lojaId, int $dias): array {
    $pdo = Database::getConnection();
    $sql = "SELECT COUNT(*) AS total_encomendas, COALESCE(SUM(valor_total), 0) AS total_faturado
            FROM encomenda
            WHERE loja_id = :lid
              AND estado != 'cancelada'
              AND data_de_criacao >= DATE_SUB(CURDATE(), INTERVAL :dias DAY)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lid', $lojaId, PDO::PARAM_INT);
    $stmt->bindValue(':dias', $dias, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total_encomendas' => 0, 'total_faturado' => 0];
}

function lojaDAL_assistenciasAbertasFechadas(int $lojaId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT
                SUM(CASE WHEN pa.estado IN ('aberto','em_diagnostico','em_reparacao') THEN 1 ELSE 0 END) AS abertos,
                SUM(CASE WHEN pa.estado IN ('concluido','fechado') THEN 1 ELSE 0 END) AS fechados
            FROM pedido_de_assistencia pa
            WHERE pa.consumidor_id IN (
                SELECT DISTINCT consumidor_id FROM encomenda WHERE loja_id = :lid
            )";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':lid' => $lojaId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: ['abertos' => 0, 'fechados' => 0];
}

function lojaDAL_encomendasPorMes(int $lojaId, int $meses): array {
    $pdo = Database::getConnection();
    $sql = "SELECT DATE_FORMAT(data_de_criacao, '%Y-%m') AS mes, COUNT(*) AS total
            FROM encomenda
            WHERE loja_id = :lid
              AND estado != 'cancelada'
              AND data_de_criacao >= DATE_SUB(CURDATE(), INTERVAL :meses MONTH)
            GROUP BY mes
            ORDER BY mes ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lid', $lojaId, PDO::PARAM_INT);
    $stmt->bindValue(':meses', $meses, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function lojaDAL_produtosMaisVendidos(int $lojaId, int $dias): array {
    $pdo = Database::getConnection();
    $sql = "SELECT p.nome, SUM(ep.quantidade) AS total
            FROM encomenda_produto ep
            INNER JOIN encomenda e ON e.id = ep.encomenda_id
            INNER JOIN produto p ON p.id = ep.produto_id
            WHERE e.loja_id = :lid
              AND e.estado != 'cancelada'
              AND e.data_de_criacao >= DATE_SUB(CURDATE(), INTERVAL :dias DAY)
            GROUP BY p.id, p.nome
            ORDER BY total DESC
            LIMIT 6";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lid', $lojaId, PDO::PARAM_INT);
    $stmt->bindValue(':dias', $dias, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function lojaDAL_assistenciasEmCursoPorEstado(int $lojaId): array {
    $pdo = Database::getConnection();
    $sql = "SELECT pa.estado, COUNT(*) AS total
            FROM pedido_de_assistencia pa
            WHERE pa.estado IN ('aberto','em_diagnostico','em_reparacao')
              AND pa.consumidor_id IN (
                  SELECT DISTINCT consumidor_id FROM encomenda WHERE loja_id = :lid
              )
            GROUP BY pa.estado";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':lid' => $lojaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function lojaDAL_satisfacaoClientes(int $lojaId, int $dias): array {
    $pdo = Database::getConnection();
    $sql = "SELECT COUNT(*) AS total, COALESCE(AVG(ap.pontuacao), 0) AS media
            FROM avaliacao_pedido ap
            WHERE ap.data >= DATE_SUB(CURDATE(), INTERVAL :dias DAY)
              AND ap.consumidor_id IN (
                  SELECT DISTINCT consumidor_id FROM encomenda WHERE loja_id = :lid
              )";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lid', $lojaId, PDO::PARAM_INT);
    $stmt->bindValue(':dias', $dias, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'media' => 0];
}

function lojaDAL_satisfacaoDistribuicao(int $lojaId, int $dias): array {
    $pdo = Database::getConnection();
    $sql = "SELECT ap.pontuacao, COUNT(*) AS total
            FROM avaliacao_pedido ap
            WHERE ap.data >= DATE_SUB(CURDATE(), INTERVAL :dias DAY)
              AND ap.consumidor_id IN (
                  SELECT DISTINCT consumidor_id FROM encomenda WHERE loja_id = :lid
              )
            GROUP BY ap.pontuacao
            ORDER BY ap.pontuacao ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lid', $lojaId, PDO::PARAM_INT);
    $stmt->bindValue(':dias', $dias, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
