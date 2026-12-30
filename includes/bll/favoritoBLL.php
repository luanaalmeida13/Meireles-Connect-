<?php

require_once __DIR__ . '/../dal/favoritoDAL.php';
require_once __DIR__ . '/../session.php';

const FAVORITO_TIPOS_VALIDOS = ['produto', 'peca', 'consumivel'];

function favoritoBLL_ehConsumidor(): bool {
    return sessaoIniciada() && utilizadorTipo() === 'consumidor';
}

function favoritoBLL_alternar(string $tipo, int $itemId): array {
    if (!favoritoBLL_ehConsumidor()) {
        return ['erros' => ['Tens de iniciar sessão como cliente.'], 'sucesso' => false, 'favorito' => false];
    }
    if (!in_array($tipo, FAVORITO_TIPOS_VALIDOS, true) || $itemId <= 0) {
        return ['erros' => ['Item inválido.'], 'sucesso' => false, 'favorito' => false];
    }

    $consumidorId = utilizadorId();
    if (favoritoDAL_existe($consumidorId, $tipo, $itemId)) {
        favoritoDAL_remover($consumidorId, $tipo, $itemId);
        return ['erros' => [], 'sucesso' => true, 'favorito' => false];
    }
    favoritoDAL_adicionar($consumidorId, $tipo, $itemId);
    return ['erros' => [], 'sucesso' => true, 'favorito' => true];
}

function favoritoBLL_remover(string $tipo, int $itemId): void {
    if (!favoritoBLL_ehConsumidor() || !in_array($tipo, FAVORITO_TIPOS_VALIDOS, true)) {
        return;
    }
    favoritoDAL_remover(utilizadorId(), $tipo, $itemId);
}

function favoritoBLL_estaNosFavoritos(string $tipo, int $itemId): bool {
    if (!favoritoBLL_ehConsumidor() || !in_array($tipo, FAVORITO_TIPOS_VALIDOS, true)) {
        return false;
    }
    return favoritoDAL_existe(utilizadorId(), $tipo, $itemId);
}

function favoritoBLL_obterItens(): array {
    if (!favoritoBLL_ehConsumidor()) {
        return [];
    }
    $consumidorId = utilizadorId();
    $itens = [];
    foreach (favoritoDAL_listarProdutos($consumidorId) as $p) {
        $itens[] = favoritoBLL_formatarItem('produto', $p);
    }
    foreach (favoritoDAL_listarPecas($consumidorId) as $p) {
        $itens[] = favoritoBLL_formatarItem('peca', $p);
    }
    foreach (favoritoDAL_listarConsumiveis($consumidorId) as $p) {
        $itens[] = favoritoBLL_formatarItem('consumivel', $p);
    }
    return $itens;
}

function favoritoBLL_formatarItem(string $tipo, array $linha): array {
    return [
        'tipo'         => $tipo,
        'id'           => (int) $linha['id'],
        'nome'         => $linha['nome'],
        'foto'         => $linha['foto'],
        'preco'        => (float) $linha['preco'],
        'data_criacao' => $linha['data_criacao'],
    ];
}

function favoritoBLL_contarItens(): int {
    if (!favoritoBLL_ehConsumidor()) {
        return 0;
    }
    return favoritoDAL_contar(utilizadorId());
}
?>
