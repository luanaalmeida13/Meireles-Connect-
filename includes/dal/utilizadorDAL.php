<?php

require_once __DIR__ . '/../../config/db.php';

function utilizadorDAL_obterPorEmail(string $email): ?array {
    $pdo  = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT id, nome, email, password, ativo FROM utilizador WHERE email = :email LIMIT 1'
    );
    $stmt->execute([':email' => $email]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function utilizadorDAL_inserirConsumidor(array $d): bool {
    $pdo = Database::getConnection();
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'INSERT INTO utilizador (nome, email, password, telefone, morada)
             VALUES (:nome, :email, :password, :telefone, :morada)'
        );
        $stmt->execute([
            ':nome'     => $d['nome'],
            ':email'    => $d['email'],
            ':password' => $d['password'],
            ':telefone' => $d['telefone'],
            ':morada'   => $d['morada'],
        ]);

        $id = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare('INSERT INTO consumidor (utilizador_id) VALUES (:id)');
        $stmt->execute([':id' => $id]);

        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
    }
    function utilizadorDAL_obterTipo(int $id): string {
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

function utilizadorDAL_obterPorId(int $id): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT id, nome, email, telefone, morada, foto, metodo_pagamento, data_criacao
         FROM utilizador WHERE id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function utilizadorDAL_atualizarPerfil(int $id, array $d): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE utilizador
            SET nome = :nome, email = :email, telefone = :telefone,
                morada = :morada, metodo_pagamento = :metodo
          WHERE id = :id'
    );
    return $stmt->execute([
        ':nome'   => $d['nome'],
        ':email'  => $d['email'],
        ':telefone' => $d['telefone'],
        ':morada' => $d['morada'],
        ':metodo' => $d['metodo_pagamento'],
        ':id'     => $id,
    ]);
}

function utilizadorDAL_atualizarFoto(int $id, string $caminhoFoto): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE utilizador SET foto = :foto WHERE id = :id');
    return $stmt->execute([':foto' => $caminhoFoto, ':id' => $id]);
}
?>