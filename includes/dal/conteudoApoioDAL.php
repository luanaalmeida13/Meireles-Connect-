<?php

require_once __DIR__ . '/../../config/db.php';

function conteudoApoioDAL_listarPorProduto(int $produtoId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT id, titulo, conteudo FROM conteudo_de_apoio_produto WHERE produto_id = :id ORDER BY id DESC');
    $stmt->execute([':id' => $produtoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function conteudoApoioDAL_listarPorPeca(int $pecaId): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT id, titulo, conteudo FROM conteudo_de_apoio_peca WHERE peca_id = :id ORDER BY id DESC');
    $stmt->execute([':id' => $pecaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
