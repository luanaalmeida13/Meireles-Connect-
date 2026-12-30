<?php

require_once __DIR__ . '/../dal/encomendaDAL.php';
require_once __DIR__ . '/../dal/utilizadorDAL.php';
require_once __DIR__ . '/../../config/mail.php';
require_once __DIR__ . '/../geo.php';
require_once __DIR__ . '/../session.php';

const ENCOMENDA_ESTADOS_FINAIS = ['entregue', 'cancelada'];

function obterEncomendasDoConsumidor(int $consumidorId): array {
    $linhas = encomendaDAL_listarPorConsumidor($consumidorId);
    foreach ($linhas as &$e) {
        $e['pode_cancelar'] = !in_array($e['estado'], ENCOMENDA_ESTADOS_FINAIS, true);
    }
    unset($e);
    return $linhas;
}

function obterDetalheEncomenda(int $encomendaId, int $consumidorId): ?array {
    $encomenda = encomendaDAL_obterPorId($encomendaId, $consumidorId);
    if ($encomenda === null) {
        return null;
    }
    $encomenda['pode_cancelar'] = !in_array($encomenda['estado'], ENCOMENDA_ESTADOS_FINAIS, true);
    $encomenda['produtos'] = encomendaDAL_listarProdutos($encomendaId);
    $encomenda['pecas']    = encomendaDAL_listarPecas($encomendaId);
    $encomenda['mapa_transito'] = obterDadosMapaTransito($encomenda);
    return $encomenda;
}

function obterDadosMapaTransito(array $encomenda): ?array {
    if ($encomenda['estado'] !== 'transito') {
        return null;
    }
    if (empty($encomenda['loja_latitude']) || empty($encomenda['loja_longitude'])) {
        return null;
    }
    $coordCliente = geo_coordenadasDaMorada((string) ($encomenda['consumidor_morada'] ?? ''));
    if ($coordCliente === null) {
        return null;
    }

    $lojaLat = (float) $encomenda['loja_latitude'];
    $lojaLng = (float) $encomenda['loja_longitude'];
    $distanciaKm = geo_distanciaKm($lojaLat, $lojaLng, $coordCliente[0], $coordCliente[1]);

    $velocidadeMediaKmH = 70.0;
    $duracaoHoras = max(0.25, $distanciaKm / $velocidadeMediaKmH);

    $inicioTimestamp  = strtotime($encomenda['data_transito'] ?? $encomenda['data_de_criacao']);
    $chegadaTimestamp = $inicioTimestamp + (int) round($duracaoHoras * 3600);

    return [
        'loja_nome'     => $encomenda['loja_nome'],
        'loja_lat'      => $lojaLat,
        'loja_lng'      => $lojaLng,
        'cliente_lat'   => $coordCliente[0],
        'cliente_lng'   => $coordCliente[1],
        'distancia_km'  => round($distanciaKm, 1),
        'duracao_horas' => round($duracaoHoras, 2),
        'inicio_iso'    => date('c', $inicioTimestamp),
        'chegada_iso'   => date('c', $chegadaTimestamp),
    ];
}

function cancelarEncomenda(int $consumidorId, int $encomendaId): array {
    if ($encomendaId <= 0) {
        return ['erros' => ['Encomenda inválida.'], 'sucesso' => false];
    }

    $encomenda = encomendaDAL_obterPorId($encomendaId, $consumidorId);
    if ($encomenda === null) {
        return ['erros' => ['Encomenda não encontrada.'], 'sucesso' => false];
    }
    if (in_array($encomenda['estado'], ENCOMENDA_ESTADOS_FINAIS, true)) {
        return ['erros' => ['Esta encomenda já não pode ser cancelada.'], 'sucesso' => false];
    }

    $ok = encomendaDAL_cancelar($encomendaId, $consumidorId);
    if (!$ok) {
        return ['erros' => ['Não foi possível cancelar a encomenda. Tenta novamente.'], 'sucesso' => false];
    }

    $consumidor = utilizadorDAL_obterPorId($consumidorId);
    if ($consumidor !== null) {
        encomendaBLL_notificarMudancaEstado($consumidor['email'], $consumidor['nome'], $encomendaId, 'cancelada');
    }

    return ['erros' => [], 'sucesso' => true];
}

function encomendaBLL_notificarMudancaEstado(string $email, string $nome, int $encomendaId, string $novoEstado): void {
    $rotulo = rotuloEstadoEncomenda($novoEstado);
    $assunto = 'A tua encomenda #' . $encomendaId . ' — ' . $rotulo;
    $corpo = '
        <p>Olá ' . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . ',</p>
        <p>O estado da tua encomenda <strong>#' . $encomendaId . '</strong> foi atualizado para:</p>
        <p style="font-size:18px;"><strong>' . htmlspecialchars($rotulo, ENT_QUOTES, 'UTF-8') . '</strong></p>
        <p>Podes acompanhar todos os detalhes na tua área de cliente, em "As minhas encomendas".</p>
        <p>Até já,<br>Equipa Meireles Connect</p>
    ';
    enviarEmail($email, $nome, $assunto, $corpo);
}

function rotuloEstadoEncomenda(string $estado): string {
    $rotulos = [
        'processamento' => 'Em processamento',
        'pago'          => 'Pago',
        'expedicao'     => 'Em expedição',
        'transito'      => 'Em trânsito',
        'entregue'      => 'Entregue',
        'cancelada'     => 'Cancelada',
    ];
    return $rotulos[$estado] ?? ucfirst($estado);
}

const ENCOMENDA_SEQUENCIA = ['processamento', 'pago', 'expedicao', 'transito', 'entregue'];

function obterTimelineEncomenda(string $estadoAtual): array {
    $passos = [];

    if ($estadoAtual === 'cancelada') {
        foreach (ENCOMENDA_SEQUENCIA as $estado) {
            $passos[] = ['nome' => rotuloEstadoEncomenda($estado), 'situacao' => 'done'];
        }
        $passos[] = ['nome' => 'Cancelada', 'situacao' => 'cancelada'];
        return $passos;
    }

    $indiceAtual = array_search($estadoAtual, ENCOMENDA_SEQUENCIA, true);
    $indiceAtual = $indiceAtual === false ? 0 : $indiceAtual;

    foreach (ENCOMENDA_SEQUENCIA as $i => $estado) {
        if ($i < $indiceAtual || $estadoAtual === 'entregue') {
            $situacao = 'done';
        } elseif ($i === $indiceAtual) {
            $situacao = 'active';
        } else {
            $situacao = 'pendente';
        }
        $passos[] = ['nome' => rotuloEstadoEncomenda($estado), 'situacao' => $situacao];
    }
    return $passos;
}
?>
