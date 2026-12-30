<?php

require_once __DIR__ . '/../dal/avaliacaoDAL.php';
require_once __DIR__ . '/../session.php';

function obterAvaliacaoProdutoDoConsumidor(int $consumidorId, int $produtoId): ?array {
    return avaliacaoDAL_obterDoConsumidor($consumidorId, $produtoId);
}

function avaliarProduto(int $consumidorId, int $produtoId, array $dados): array {
    $erros = [];

    if ($produtoId <= 0) {
        return ['erros' => ['Produto inválido.'], 'sucesso' => false];
    }
    if (avaliacaoDAL_obterDoConsumidor($consumidorId, $produtoId)) {
        $erros[] = 'Já avaliaste este produto.';
    }

    $pontuacao = (int) ($dados['pontuacao'] ?? 0);
    if ($pontuacao < 1 || $pontuacao > 5) {
        $erros[] = 'Escolhe uma pontuação entre 1 e 5.';
    }

    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $comentario = trim($dados['comentario'] ?? '');
    $ok = avaliacaoDAL_inserirProduto($consumidorId, $produtoId, $pontuacao, $comentario !== '' ? $comentario : null);

    return $ok ? ['erros' => [], 'sucesso' => true] : ['erros' => ['Ocorreu um erro ao guardar a avaliação.'], 'sucesso' => false];
}

function listarAvaliacoesDoProduto(int $produtoId): array {
    return avaliacaoDAL_listarPorProduto($produtoId);
}

function obterResumoAvaliacoesProduto(int $produtoId): array {
    return avaliacaoDAL_resumoPorProduto($produtoId);
}
?>
