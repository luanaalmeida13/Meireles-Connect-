<?php
require_once __DIR__ . '/../../config/db.php';

function receitaDAL_listarTodas(): array {
    $pdo = Database::getConnection();
    return $pdo->query('SELECT * FROM receita ORDER BY data_criacao DESC')->fetchAll(PDO::FETCH_ASSOC);
}

function receitaDAL_obterPorSlug(string $slug): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT * FROM receita WHERE slug = :slug LIMIT 1');
    $stmt->execute([':slug' => $slug]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    return $linha ?: null;
}

function receitaDAL_slugExiste(string $slug): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT 1 FROM receita WHERE slug = :slug LIMIT 1');
    $stmt->execute([':slug' => $slug]);
    return (bool) $stmt->fetchColumn();
}

function receitaDAL_inserir(array $r): int {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO receita (slug, titulo, meta, video, imagem, ingredientes, passos)
         VALUES (:slug, :titulo, :meta, :video, :imagem, :ingredientes, :passos)'
    );
    $ok = $stmt->execute([
        ':slug'         => $r['slug'],
        ':titulo'       => $r['titulo'],
        ':meta'         => $r['meta'],
        ':video'        => $r['video'],
        ':imagem'       => $r['imagem'],
        ':ingredientes' => $r['ingredientes'],
        ':passos'       => $r['passos'],
    ]);
    return $ok ? (int) $pdo->lastInsertId() : 0;
}

function receitaDAL_remover(int $id): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('DELETE FROM receita WHERE id = :id');
    return $stmt->execute([':id' => $id]);
}
?>
