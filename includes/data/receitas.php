<?php

require_once __DIR__ . '/../dal/receitaDAL.php';

function receitaParaLista(array $r): array {
    $paraLista = fn(string $texto) => array_values(array_filter(array_map('trim', explode("\n", $texto)), fn($l) => $l !== ''));
    return [
        'slug'         => $r['slug'],
        'titulo'       => $r['titulo'],
        'meta'         => $r['meta'],
        'video'        => $r['video'],
        'imagem'       => $r['imagem'],
        'ingredientes' => $paraLista($r['ingredientes']),
        'passos'       => $paraLista($r['passos']),
    ];
}

function obterReceitas(): array {
    return array_map('receitaParaLista', receitaDAL_listarTodas());
}

function obterReceitaPorSlug(string $slug): ?array {
    $r = receitaDAL_obterPorSlug($slug);
    return $r ? receitaParaLista($r) : null;
}
?>
