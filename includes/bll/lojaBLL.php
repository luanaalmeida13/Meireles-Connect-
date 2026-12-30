<?php

require_once __DIR__ . '/../dal/lojaDAL.php';
require_once __DIR__ . '/../bll/utilizadorBLL.php';
require_once __DIR__ . '/../bll/encomendaBLL.php';
require_once __DIR__ . '/../session.php';

function obterLojaIdDoResponsavel(int $utilizadorId): ?int {
    return lojaDAL_obterLojaIdDoResponsavel($utilizadorId);
}

function obterLojaDoResponsavel(int $utilizadorId): ?array {
    $lojaId = obterLojaIdDoResponsavel($utilizadorId);
    return $lojaId ? lojaDAL_obterLoja($lojaId) : null;
}

function obterEncomendasDaLoja(int $lojaId): array {
    return lojaDAL_listarEncomendas($lojaId);
}

function obterDetalheEncomendaDaLoja(int $encomendaId, int $lojaId): ?array {
    $encomenda = lojaDAL_obterEncomenda($encomendaId, $lojaId);
    if ($encomenda === null) {
        return null;
    }
    $encomenda['produtos'] = lojaDAL_listarProdutosEncomenda($encomendaId);
    $encomenda['pecas']    = lojaDAL_listarPecasEncomenda($encomendaId);
    return $encomenda;
}

function atualizarEstadoEncomendaDaLoja(int $encomendaId, int $lojaId, string $estado): array {
    if (!in_array($estado, ENCOMENDA_SEQUENCIA_COMPLETA, true)) {
        return ['erros' => ['Estado inválido.'], 'sucesso' => false];
    }

    $encomendaAtual = lojaDAL_obterEncomenda($encomendaId, $lojaId);
    if ($encomendaAtual === null) {
        return ['erros' => ['Encomenda não encontrada.'], 'sucesso' => false];
    }
    $jaEstavaEntregue = $encomendaAtual['estado'] === 'entregue';

    $ok = lojaDAL_atualizarEstadoEncomenda($encomendaId, $lojaId, $estado);
    if (!$ok) {
        return ['erros' => ['Não foi possível atualizar o estado desta encomenda.'], 'sucesso' => false];
    }

    if ($estado === 'entregue' && !$jaEstavaEntregue) {
        registarProdutosEGarantiasDaEncomenda($encomendaId, (int) $encomendaAtual['consumidor_id']);
    }

    if ($estado === 'transito') {
        lojaDAL_marcarDataTransito($encomendaId, $lojaId);
    }

    encomendaBLL_notificarMudancaEstado(
        $encomendaAtual['consumidor_email'],
        $encomendaAtual['consumidor_nome'],
        $encomendaId,
        $estado
    );

    return ['erros' => [], 'sucesso' => true];
}

const ENCOMENDA_SEQUENCIA_COMPLETA = ['processamento', 'pago', 'expedicao', 'transito', 'entregue', 'cancelada'];

function processarEntregasAutomaticas(): int {
    $total = 0;
    foreach (encomendaDAL_listarEmTransito() as $encomenda) {
        $mapa = obterDadosMapaTransito($encomenda);
        if ($mapa === null || strtotime($mapa['chegada_iso']) > time()) {
            continue;
        }

        $lojaId = (int) $encomenda['loja_id'];
        $ok = lojaDAL_atualizarEstadoEncomenda((int) $encomenda['id'], $lojaId, 'entregue');
        if (!$ok) {
            continue;
        }

        registarProdutosEGarantiasDaEncomenda((int) $encomenda['id'], (int) $encomenda['consumidor_id']);
        encomendaBLL_notificarMudancaEstado(
            $encomenda['consumidor_email'],
            $encomenda['consumidor_nome'],
            (int) $encomenda['id'],
            'entregue'
        );
        $total++;
    }
    return $total;
}

function registarProdutosEGarantiasDaEncomenda(int $encomendaId, int $consumidorId): void {
    $produtos   = lojaDAL_listarProdutosEncomenda($encomendaId);
    $dataInicio = date('Y-m-d');
    $dataFim    = date('Y-m-d', strtotime('+3 years'));

    foreach ($produtos as $item) {
        for ($i = 0; $i < (int) $item['quantidade']; $i++) {
            $numeroSerie    = gerarNumeroSerieProduto((int) $item['produto_id']);
            $produtoUnicoId = lojaDAL_registarProdutoUnico((int) $item['produto_id'], $numeroSerie, $dataInicio);
            if ($produtoUnicoId > 0) {
                lojaDAL_registarGarantia($produtoUnicoId, $consumidorId, $dataInicio, $dataFim);
            }
        }
    }
}

function gerarNumeroSerieProduto(int $produtoId): string {
    do {
        $numeroSerie = 'MR' . date('Y') . str_pad((string) $produtoId, 4, '0', STR_PAD_LEFT)
            . '-' . strtoupper(bin2hex(random_bytes(4)));
    } while (lojaDAL_numeroSerieExiste($numeroSerie));
    return $numeroSerie;
}

function obterStockDaLoja(int $lojaId): array {
    return lojaDAL_listarStockProdutos($lojaId);
}

function obterProdutosComStockBaixo(int $lojaId, int $limite = 2): array {
    return lojaDAL_listarStockBaixoRegistado($lojaId, $limite);
}

function adicionarStockProdutoDaLoja(int $lojaId, int $produtoId, int $quantidade): array {
    $erros = [];
    if ($produtoId <= 0) {
        $erros[] = 'Produto inválido.';
    }
    if ($quantidade <= 0) {
        $erros[] = 'Indica uma quantidade superior a 0.';
    }
    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }
    $ok = lojaDAL_adicionarStockProduto($lojaId, $produtoId, $quantidade);
    if (!$ok) {
        return ['erros' => ['Não foi possível atualizar o stock.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

const LOJA_PERIODOS = [30 => 'Últimos 30 dias', 90 => 'Últimos 3 meses', 180 => 'Últimos 6 meses', 365 => 'Último ano'];

function obterRelatorioLoja(int $lojaId, int $dias): array {
    $volume = lojaDAL_volumeEncomendas($lojaId, $dias);
    $totalEncomendas = (int) $volume['total_encomendas'];
    $totalFaturado   = (float) $volume['total_faturado'];
    $ticketMedio     = $totalEncomendas > 0 ? $totalFaturado / $totalEncomendas : 0.0;

    $assistencias = lojaDAL_assistenciasAbertasFechadas($lojaId);

    return [
        'total_encomendas' => $totalEncomendas,
        'total_faturado'   => $totalFaturado,
        'ticket_medio'     => $ticketMedio,
        'assistencias_abertas' => (int) ($assistencias['abertos'] ?? 0),
        'assistencias_fechadas' => (int) ($assistencias['fechados'] ?? 0),
    ];
}

function rotuloMesLoja(string $anoMes): string {
    $meses = ['01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr', '05' => 'Mai', '06' => 'Jun',
              '07' => 'Jul', '08' => 'Ago', '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez'];
    [$ano, $mes] = explode('-', $anoMes);
    return ($meses[$mes] ?? $mes) . '/' . substr($ano, 2);
}

function obterDashboardLoja(int $lojaId, int $dias): array {
    $meses = max(1, (int) ceil($dias / 30));
    return [
        'porMes'        => lojaDAL_encomendasPorMes($lojaId, $meses),
        'maisVendidos'  => lojaDAL_produtosMaisVendidos($lojaId, $dias),
        'assistencias'  => lojaDAL_assistenciasEmCursoPorEstado($lojaId),
        'satisfacao'    => lojaDAL_satisfacaoClientes($lojaId, $dias),
        'satisfacaoDist'=> lojaDAL_satisfacaoDistribuicao($lojaId, $dias),
    ];
}

function gerarCsvRelatorioLoja(int $lojaId, int $dias): string {
    $relatorio = obterRelatorioLoja($lojaId, $dias);
    $cabecalho = ['Indicador', 'Valor'];
    $linhas = [
        ['Período (dias)', $dias],
        ['Volume de encomendas', $relatorio['total_encomendas']],
        ['Faturação (€)', number_format((float) $relatorio['total_faturado'], 2, ',', '.')],
        ['Ticket médio (€)', number_format((float) $relatorio['ticket_medio'], 2, ',', '.')],
        ['Assistências abertas', $relatorio['assistencias_abertas']],
        ['Assistências fechadas', $relatorio['assistencias_fechadas']],
    ];

    $linhasTexto = array_map(fn($linha) => implode(';', array_map('lojaCsvEscapar', $linha)), $linhas);
    $bom = "\xEF\xBB\xBF";
    return $bom . implode(';', array_map('lojaCsvEscapar', $cabecalho)) . "\r\n" . implode("\r\n", $linhasTexto);
}

function lojaCsvEscapar($valor): string {
    $valor = (string) $valor;
    if (str_contains($valor, ';') || str_contains($valor, '"') || str_contains($valor, "\n")) {
        return '"' . str_replace('"', '""', $valor) . '"';
    }
    return $valor;
}
?>
