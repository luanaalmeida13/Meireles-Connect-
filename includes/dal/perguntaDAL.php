<?php
require_once __DIR__ . '/../../config/db.php';

function perguntaDAL_inserir(?int $consumidorId, string $nome, string $email, string $assunto, string $mensagem): int {
    $pdo = Database::getConnection();
    $sql = 'INSERT INTO pergunta (consumidor_id, nome, email, assunto, mensagem)
            VALUES (:cid, :nome, :email, :assunto, :msg)';
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':cid'     => $consumidorId,
        ':nome'    => $nome,
        ':email'   => $email,
        ':assunto' => $assunto,
        ':msg'     => $mensagem,
    ]);
    return $ok ? (int) $pdo->lastInsertId() : 0;
}

function perguntaDAL_listarTodas(): array {
    $pdo = Database::getConnection();
    $sql = 'SELECT id, nome, email, assunto, mensagem, resposta, data_criacao, data_resposta
            FROM pergunta
            ORDER BY (resposta IS NULL) DESC, data_criacao DESC';
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function perguntaDAL_obterPorId(int $id): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT * FROM pergunta WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function perguntaDAL_responder(int $id, string $resposta): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE pergunta SET resposta = :resposta, data_resposta = NOW() WHERE id = :id'
    );
    return $stmt->execute([':resposta' => $resposta, ':id' => $id]);
}
?>
