<?php
require_once __DIR__ . '/../../config/db.php';

function pagamentoDAL_listarMetodos(): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->query('SELECT id, tipo, detalhes FROM metodo_de_pagamento ORDER BY id');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function pagamentoDAL_obterMetodo(int $metodoId): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT id, tipo, detalhes FROM metodo_de_pagamento WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $metodoId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function pagamentoDAL_obterMetodoPredefinidoDoConsumidor(int $consumidorId): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT mp.id, mp.tipo, mp.detalhes, mpc.ultimos_4_digitos
         FROM metodo_pagamento_consumidor mpc
         INNER JOIN metodo_de_pagamento mp ON mp.id = mpc.id_metodo_pagamento
         WHERE mpc.consumidor_id = :cid AND mpc.predefinido = 1
         LIMIT 1'
    );
    $stmt->execute([':cid' => $consumidorId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function pagamentoDAL_registar(int $encomendaId, int $metodoId, float $valor, string $estado = 'pago'): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO pagamento (encomenda_id, metodo_id, valor, data_pagamento, estado)
         VALUES (:eid, :mid, :valor, CURRENT_TIMESTAMP, :estado)'
    );
    return $stmt->execute([
        ':eid'    => $encomendaId,
        ':mid'    => $metodoId,
        ':valor'  => $valor,
        ':estado' => $estado,
    ]);
}
?>
