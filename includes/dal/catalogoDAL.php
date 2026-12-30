<?php
require_once __DIR__ . '/../../config/db.php';

class CatalogoDAL {

    public static function getProdutos(?string $categoria = null): array {
        $pdo = Database::getConnection();
        if ($categoria) {
            $stmt = $pdo->prepare("SELECT * FROM produto WHERE categoria LIKE ? ORDER BY categoria, nome");
            $stmt->execute([$categoria . '%']);
        } else {
            $stmt = $pdo->query("SELECT * FROM produto ORDER BY categoria, nome");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getProdutosMaisProcurados(int $limite = 4): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT p.*, COUNT(pc.id) AS total_cliques
             FROM produto p
             LEFT JOIN produto_clique pc ON pc.produto_id = p.id
             GROUP BY p.id
             ORDER BY total_cliques DESC, p.nome
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getCategorias(): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT DISTINCT categoria FROM produto WHERE categoria IS NOT NULL ORDER BY categoria");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getProdutoById(int $id): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM produto WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function registarCliqueProduto(int $produtoId, ?int $consumidorId): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO produto_clique (produto_id, consumidor_id) VALUES (:pid, :cid)");
        return $stmt->execute([':pid' => $produtoId, ':cid' => $consumidorId]);
    }

    public static function getPecas(?string $tipo = null): array {
        $pdo = Database::getConnection();
        if ($tipo) {
            $stmt = $pdo->prepare("SELECT * FROM peca WHERE tipo = ? ORDER BY nome");
            $stmt->execute([$tipo]);
        } else {
            $stmt = $pdo->query("SELECT * FROM peca ORDER BY tipo, nome");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getPecasPorProduto(int $produtoId): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT p.*
             FROM peca p
             INNER JOIN peca_produto pp ON pp.peca_id = p.id
             WHERE pp.produto_id = ?
             ORDER BY p.tipo, p.nome"
        );
        $stmt->execute([$produtoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getPecaById(int $id): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM peca WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function getProdutosPorPeca(int $pecaId): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT pr.*
             FROM produto pr
             INNER JOIN peca_produto pp ON pp.produto_id = pr.id
             WHERE pp.peca_id = ?
             ORDER BY pr.categoria, pr.nome"
        );
        $stmt->execute([$pecaId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getPecasAlternativas(int $pecaId): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT p.*, pc.observacoes
             FROM peca_compativel pc
             INNER JOIN peca p ON p.id = pc.peca_substituta_id
             WHERE pc.peca_original_id = ?
             UNION
             SELECT p.*, pc.observacoes
             FROM peca_compativel pc
             INNER JOIN peca p ON p.id = pc.peca_original_id
             WHERE pc.peca_substituta_id = ?
             ORDER BY nome"
        );
        $stmt->execute([$pecaId, $pecaId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getPecasPorNumeroDeSerie(string $numeroDeSerie): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT p.*
             FROM peca p
             INNER JOIN peca_produto pp ON pp.peca_id = p.id
             INNER JOIN produto_unico pu ON pu.produto_id = pp.produto_id
             WHERE pu.numero_de_serie = ?
             ORDER BY p.tipo, p.nome"
        );
        $stmt->execute([$numeroDeSerie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getProdutoPorNumeroDeSerie(string $numeroDeSerie): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT pr.*
             FROM produto pr
             INNER JOIN produto_unico pu ON pu.produto_id = pr.id
             WHERE pu.numero_de_serie = ?"
        );
        $stmt->execute([$numeroDeSerie]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function getConsumiveis(?string $tipo = null): array {
        $pdo = Database::getConnection();
        if ($tipo) {
            $stmt = $pdo->prepare("SELECT * FROM consumivel WHERE tipo = ? ORDER BY nome");
            $stmt->execute([$tipo]);
        } else {
            $stmt = $pdo->query("SELECT * FROM consumivel ORDER BY tipo, nome");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getTiposConsumiveis(): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT DISTINCT tipo FROM consumivel WHERE tipo IS NOT NULL ORDER BY tipo");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getConsumivelById(int $id): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM consumivel WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}