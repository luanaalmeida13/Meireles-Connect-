<?php

require_once __DIR__ . '/../dal/subscricaoDAL.php';
require_once __DIR__ . '/../session.php';

const SUBSCRICAO_PERIODICIDADES = ['mensal', 'trimestral'];

function rotuloPeriodicidade(string $periodicidade): string {
    $rotulos = [
        'mensal'     => 'Mensal',
        'trimestral' => 'Trimestral',
        'semestral'  => 'Semestral',
        'anual'      => 'Anual',
    ];
    return $rotulos[$periodicidade] ?? ucfirst($periodicidade);
}

function rotuloEstadoSubscricao(string $estado): string {
    $rotulos = ['ativa' => 'Ativa', 'suspensa' => 'Suspensa', 'cancelada' => 'Cancelada'];
    return $rotulos[$estado] ?? ucfirst($estado);
}

function mesesPorPeriodicidade(string $periodicidade): int {
    $meses = ['mensal' => 1, 'trimestral' => 3, 'semestral' => 6, 'anual' => 12];
    return $meses[$periodicidade] ?? 1;
}

function obterSubscricaoDoConsumidor(int $consumidorId): ?array {
    $subscricao = subscricaoDAL_obterPorConsumidor($consumidorId);
    if ($subscricao === null || $subscricao['estado'] === 'cancelada') {
        return null;
    }
    $subscricao['itens'] = subscricaoDAL_listarItens((int) $subscricao['id']);
    return $subscricao;
}

function obterConsumiveisDisponiveis(): array {
    return subscricaoDAL_listarConsumiveisDisponiveis();
}

function criarSubscricao(int $consumidorId, string $periodicidade): array {
    if (!in_array($periodicidade, SUBSCRICAO_PERIODICIDADES, true)) {
        return ['erros' => ['Periodicidade inválida.'], 'sucesso' => false];
    }

    $proximaEntrega = (new DateTime('today'))
        ->modify('+' . mesesPorPeriodicidade($periodicidade) . ' months')
        ->format('Y-m-d');

    $id = subscricaoDAL_criar($consumidorId, $periodicidade, $proximaEntrega);
    if ($id === 0) {
        return ['erros' => ['Não foi possível criar a subscrição. Tenta novamente.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

function adicionarConsumivelSubscricao(int $consumidorId, int $consumivelId, int $quantidade): array {
    $subscricao = subscricaoDAL_obterPorConsumidor($consumidorId);
    if ($subscricao === null || $subscricao['estado'] === 'cancelada') {
        return ['erros' => ['Não tens nenhuma subscrição ativa.'], 'sucesso' => false];
    }
    if ($consumivelId <= 0) {
        return ['erros' => ['Seleciona um consumível válido.'], 'sucesso' => false];
    }
    if ($quantidade <= 0) {
        $quantidade = 1;
    }

    $ok = subscricaoDAL_adicionarItem((int) $subscricao['id'], $consumivelId, $quantidade);
    if (!$ok) {
        return ['erros' => ['Não foi possível adicionar o consumível.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

function removerConsumivelSubscricao(int $consumidorId, int $consumivelId): array {
    $subscricao = subscricaoDAL_obterPorConsumidor($consumidorId);
    if ($subscricao === null || $subscricao['estado'] === 'cancelada') {
        return ['erros' => ['Não tens nenhuma subscrição ativa.'], 'sucesso' => false];
    }

    $ok = subscricaoDAL_removerItem((int) $subscricao['id'], $consumivelId);
    if (!$ok) {
        return ['erros' => ['Não foi possível remover o consumível.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

function cancelarSubscricaoConsumiveis(int $consumidorId): array {
    $subscricao = subscricaoDAL_obterPorConsumidor($consumidorId);
    if ($subscricao === null || $subscricao['estado'] === 'cancelada') {
        return ['erros' => ['Não tens nenhuma subscrição para cancelar.'], 'sucesso' => false];
    }

    $ok = subscricaoDAL_atualizarEstado((int) $subscricao['id'], $consumidorId, 'cancelada');
    if (!$ok) {
        return ['erros' => ['Não foi possível cancelar a subscrição.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}
?>
