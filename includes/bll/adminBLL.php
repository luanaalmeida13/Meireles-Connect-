<?php

require_once __DIR__ . '/../dal/adminDAL.php';
require_once __DIR__ . '/../geo.php';
require_once __DIR__ . '/../session.php';

const ADMIN_PERMISSOES_DISPONIVEIS = [
    'gestao_utilizadores'        => 'Gestão de utilizadores',
    'gestao_permissoes'          => 'Gestão de permissões',
    'gestao_catalogo'            => 'Gestão do catálogo',
    'gestao_assistencia'         => 'Gestão de pedidos de assistência',
    'gestao_encomendas'          => 'Gestão de encomendas',
    'gestao_garantias'           => 'Gestão de garantias',
    'gestao_identificacao_pecas' => 'Gestão de identificação de peças',
    'relatorios'                 => 'Relatórios',
    'dashboard'                  => 'Dashboard operacional',
];

const ADMIN_TIPOS_UTILIZADOR = ['admin', 'responsavel', 'cat', 'consumidor'];

const ADMIN_ESTADOS_ENCOMENDA    = ['processamento', 'pago', 'expedicao', 'transito', 'entregue', 'cancelada'];
const ADMIN_ESTADOS_ASSISTENCIA  = ['aberto', 'em_diagnostico', 'em_reparacao', 'concluido', 'fechado'];
const ADMIN_ESTADOS_GARANTIA     = ['ativa', 'pedida', 'expirada', 'rejeitada'];


function obterUtilizadores(?string $tipo = null): array {
    return adminDAL_listarUtilizadores($tipo);
}

function obterUtilizadorAdmin(int $id): ?array {
    return adminDAL_obterUtilizador($id);
}

function atualizarUtilizadorAdmin(int $id, array $dados): array {
    $erros = [];
    $nome  = trim($dados['nome'] ?? '');
    $email = trim($dados['email'] ?? '');

    if ($nome === '' || mb_strlen($nome) < 3) {
        $erros[] = 'Indica o nome completo (mínimo 3 caracteres).';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indica um email válido.';
    }
    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $morada = trim($dados['morada'] ?? '') ?: null;

    if (adminDAL_obterTipoUtilizador($id) === 'cat' && $morada !== null) {
        $cidade = geo_extrairNomeCidade($morada);
        if ($cidade !== null) {
            $nome = 'CAT ' . $cidade;
        }
    }

    $ok = adminDAL_atualizarUtilizador($id, [
        'nome'     => $nome,
        'email'    => $email,
        'telefone' => trim($dados['telefone'] ?? '') ?: null,
        'morada'   => $morada,
    ]);

    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao atualizar o utilizador.'], 'sucesso' => false];
}

function definirAtivoUtilizador(int $id, bool $ativo): bool {
    if (!$ativo && adminDAL_obterTipoUtilizador($id) === 'admin') {
        return false;
    }
    return adminDAL_definirAtivo($id, $ativo);
}

function alterarTipoUtilizadorAdmin(int $id, array $dados): array {
    $tipoAtual = adminDAL_obterTipoUtilizador($id);
    if ($tipoAtual === 'admin') {
        return ['erros' => ['Não é possível alterar o tipo de uma conta de administrador.'], 'sucesso' => false];
    }

    $novoTipo = $dados['tipo'] ?? '';
    if (!in_array($novoTipo, ['responsavel', 'cat', 'consumidor'], true)) {
        return ['erros' => ['Tipo de utilizador inválido.'], 'sucesso' => false];
    }
    if ($novoTipo === $tipoAtual) {
        return ['erros' => [], 'sucesso' => true];
    }
    if ($novoTipo === 'responsavel' && empty($dados['loja_id'])) {
        return ['erros' => ['Seleciona a loja do responsável.'], 'sucesso' => false];
    }

    $ok = adminDAL_alterarTipoUtilizador($id, $novoTipo, [
        'loja_id' => $dados['loja_id'] ?? null,
    ]);

    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao alterar o tipo de utilizador.'], 'sucesso' => false];
}


function obterMatrizPermissoes(): array {
    $matriz = adminDAL_obterMatrizPermissoes();
    foreach (ADMIN_TIPOS_UTILIZADOR as $tipo) {
        $matriz[$tipo] = $matriz[$tipo] ?? [];
    }
    return $matriz;
}

function guardarPermissoesTipo(string $tipo, array $codigos): array {
    if (!in_array($tipo, ADMIN_TIPOS_UTILIZADOR, true)) {
        return ['erros' => ['Tipo de utilizador inválido.'], 'sucesso' => false];
    }
    $codigosValidos = array_intersect($codigos, array_keys(ADMIN_PERMISSOES_DISPONIVEIS));
    $ok = adminDAL_definirPermissoesTipo($tipo, $codigosValidos);
    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao guardar as permissões.'], 'sucesso' => false];
}


function guardarFotoCatalogo(array $ficheiro, string $pasta, string $prefixo): ?string {
    if (($ficheiro['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($ficheiro['tmp_name']);
    if (!isset($permitidos[$mime]) || $ficheiro['size'] > 4 * 1024 * 1024) {
        return null;
    }
    $pastaBase = dirname(__DIR__, 2) . '/uploads/catalogo/' . $pasta;
    if (!is_dir($pastaBase) && !mkdir($pastaBase, 0775, true) && !is_dir($pastaBase)) {
        return null;
    }
    $nome = $prefixo . '_' . time() . '_' . random_int(1000, 9999) . '.' . $permitidos[$mime];
    if (!move_uploaded_file($ficheiro['tmp_name'], $pastaBase . '/' . $nome)) {
        return null;
    }
    return 'uploads/catalogo/' . $pasta . '/' . $nome;
}

function guardarVideoConteudo(array $ficheiro): ?string {
    if (($ficheiro['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $permitidos = ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/ogg' => 'ogv'];
    $mime = mime_content_type($ficheiro['tmp_name']);
    if (!isset($permitidos[$mime]) || $ficheiro['size'] > 40 * 1024 * 1024) {
        return null;
    }
    $pastaBase = dirname(__DIR__, 2) . '/uploads/conteudos';
    if (!is_dir($pastaBase) && !mkdir($pastaBase, 0775, true) && !is_dir($pastaBase)) {
        return null;
    }
    $nome = 'video_' . time() . '_' . random_int(1000, 9999) . '.' . $permitidos[$mime];
    if (!move_uploaded_file($ficheiro['tmp_name'], $pastaBase . '/' . $nome)) {
        return null;
    }
    return 'uploads/conteudos/' . $nome;
}

function guardarProdutoAdmin(?int $id, array $dados, ?array $ficheiroFoto = null): array {
    $erros = [];
    $nome  = trim($dados['nome'] ?? '');
    $preco = (float) ($dados['preco_unitario'] ?? 0);

    if ($nome === '') {
        $erros[] = 'Indica o nome do produto.';
    }
    if ($preco < 0) {
        $erros[] = 'O preço não pode ser negativo.';
    }
    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $dados['preco_unitario'] = $preco;
    $novaFoto = $ficheiroFoto ? guardarFotoCatalogo($ficheiroFoto, 'produtos', 'produto') : null;
    $dados['foto'] = $novaFoto ?? ($dados['foto_atual'] ?? null);

    $ok = adminDAL_guardarProduto($id, $dados);
    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao guardar o produto.'], 'sucesso' => false];
}

function guardarPecaAdmin(?int $id, array $dados, ?array $ficheiroFoto = null): array {
    $erros = [];
    $nome  = trim($dados['nome'] ?? '');
    $preco = (float) ($dados['preco'] ?? 0);
    $tipo  = $dados['tipo'] ?? 'peca';

    if ($nome === '') {
        $erros[] = 'Indica o nome da peça.';
    }
    if (!in_array($tipo, ['peca', 'acessorio'], true)) {
        $erros[] = 'Tipo de peça inválido.';
    }
    if ($preco < 0) {
        $erros[] = 'O preço não pode ser negativo.';
    }
    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $dados['preco'] = $preco;
    $novaFoto = $ficheiroFoto ? guardarFotoCatalogo($ficheiroFoto, 'pecas', 'peca') : null;
    $dados['foto'] = $novaFoto ?? ($dados['foto_atual'] ?? null);

    $ok = adminDAL_guardarPeca($id, $dados);
    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao guardar a peça.'], 'sucesso' => false];
}

function guardarConsumivelAdmin(?int $id, array $dados, ?array $ficheiroFoto = null): array {
    $erros = [];
    $nome  = trim($dados['nome'] ?? '');
    $preco = (float) ($dados['preco'] ?? 0);

    if ($nome === '') {
        $erros[] = 'Indica o nome do consumível.';
    }
    if ($preco < 0) {
        $erros[] = 'O preço não pode ser negativo.';
    }
    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $dados['preco'] = $preco;
    $novaFoto = $ficheiroFoto ? guardarFotoCatalogo($ficheiroFoto, 'consumiveis', 'consumivel') : null;
    $dados['foto'] = $novaFoto ?? ($dados['foto_atual'] ?? null);

    $ok = adminDAL_guardarConsumivel($id, $dados);
    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao guardar o consumível.'], 'sucesso' => false];
}


function obterAssistenciasAdmin(array $filtros = []): array {
    return adminDAL_listarAssistencias($filtros);
}

function atribuirCatAssistencia(int $pedidoId, ?int $catId): array {
    $pedido = adminDAL_obterAssistencia($pedidoId);
    if ($pedido === null || $pedido['estado'] !== 'aberto') {
        return ['erros' => ['Só é possível atribuir um CAT a pedidos no estado "Aberto".'], 'sucesso' => false];
    }
    $ok = adminDAL_atribuirCat($pedidoId, $catId);
    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao atribuir o CAT.'], 'sucesso' => false];
}


function validarProvaCompraGarantia(int $id, bool $aprovar): array {
    $estado = $aprovar ? 'ativa' : 'rejeitada';
    if (!in_array($estado, ADMIN_ESTADOS_GARANTIA, true)) {
        return ['erros' => ['Estado inválido.'], 'sucesso' => false];
    }
    $ok = adminDAL_definirEstadoGarantia($id, $estado);
    return $ok
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao validar a garantia.'], 'sucesso' => false];
}


function obterIntervaloFiltro(array $filtros): array {
    $fim    = $filtros['fim'] ?? date('Y-m-d');
    $inicio = $filtros['inicio'] ?? date('Y-m-d', strtotime('-6 months'));
    return [$inicio, $fim];
}

function obterIntervaloAnterior(string $inicio, string $fim): array {
    $dias = max(1, (strtotime($fim) - strtotime($inicio)) / 86400);
    $novoFim    = date('Y-m-d', strtotime($inicio . ' -1 day'));
    $novoInicio = date('Y-m-d', strtotime($novoFim . ' -' . (int) $dias . ' days'));
    return [$novoInicio, $novoFim];
}

function rotuloMesAdmin(string $anoMes): string {
    $meses = ['01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr', '05' => 'Mai', '06' => 'Jun',
              '07' => 'Jul', '08' => 'Ago', '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez'];
    [$ano, $mes] = explode('-', $anoMes);
    return ($meses[$mes] ?? $mes) . '/' . substr($ano, 2);
}

function variacaoPercentual(float $atual, float $anterior): ?float {
    if ($anterior == 0.0) {
        return null;
    }
    return round((($atual - $anterior) / $anterior) * 100, 1);
}

function duracaoEmDias(string $inicio, string $fim): int {
    return (int) max(1, round((strtotime($fim) - strtotime($inicio)) / 86400));
}

function rotuloPeriodo(int $dias): string {
    if ($dias >= 360 && $dias <= 370) {
        return '1 ano anterior';
    }
    if ($dias >= 28) {
        $meses = (int) round($dias / 30);
        if ($meses >= 1 && abs($dias - $meses * 30) <= 3) {
            return $meses === 1 ? '1 mês anterior' : $meses . ' meses anteriores';
        }
    }
    return $dias === 1 ? '1 dia anterior' : $dias . ' dias anteriores';
}

function obterDashboardAdmin(array $filtros = []): array {
    [$inicio, $fim] = obterIntervaloFiltro($filtros);
    [$inicioAnt, $fimAnt] = obterIntervaloAnterior($inicio, $fim);
    $rotuloPeriodoAnterior = rotuloPeriodo(duracaoEmDias($inicio, $fim));

    $resumo    = adminDAL_resumoEncomendas($inicio, $fim);
    $resumoAnt = adminDAL_resumoEncomendas($inicioAnt, $fimAnt);

    return [
        'inicio' => $inicio, 'fim' => $fim,
        'inicio_anterior' => $inicioAnt, 'fim_anterior' => $fimAnt,
        'rotulo_periodo_anterior' => $rotuloPeriodoAnterior,
        'resumo' => $resumo,
        'resumo_anterior' => $resumoAnt,
        'variacao_receita'    => variacaoPercentual((float) $resumo['receita'], (float) $resumoAnt['receita']),
        'variacao_encomendas' => variacaoPercentual((float) $resumo['total'], (float) $resumoAnt['total']),
        'receita_por_mes'    => adminDAL_receitaPorMes($inicio, $fim),
        'encomendas_estado'  => adminDAL_encomendasPorEstado($inicio, $fim),
        'encomendas_loja'    => adminDAL_encomendasPorLoja($inicio, $fim),
        'receita_categoria'  => adminDAL_receitaPorCategoria($inicio, $fim),
        'distribuicao_geo_clientes'     => adminDAL_distribuicaoGeograficaClientes(),
        'distribuicao_geo_assistencias' => adminDAL_distribuicaoGeograficaAssistencias(),
        'assistencias_estado'    => adminDAL_assistenciasPorEstadoGlobal($inicio, $fim),
        'assistencias_mes'       => adminDAL_assistenciasAbertasFechadasPorMes($inicio, $fim),
        'tempo_resolucao_cat'    => adminDAL_tempoResolucaoPorCat($inicio, $fim),
        'tempo_ativacao_garantia' => adminDAL_tempoMedioAtivacaoGarantia(),
        'top_pecas'    => adminDAL_topPecasMaisEncomendadas(),
        'rutura_stock' => adminDAL_taxaRupturaStock(),
    ];
}

function obterDashboardTematico(string $tema, array $filtros = []): array {
    [$inicio, $fim] = obterIntervaloFiltro($filtros);

    switch ($tema) {
        case 'financeiro':
            return [
                'inicio' => $inicio, 'fim' => $fim,
                'resumo'           => adminDAL_resumoEncomendas($inicio, $fim),
                'receita_mes'      => adminDAL_receitaPorMes($inicio, $fim),
                'receita_canal'    => adminDAL_receitaPorCanalPagamento($inicio, $fim),
                'extensoes'        => adminDAL_valorExtensoesGarantia($inicio, $fim),
                'vendas_categoria_mes' => adminDAL_vendasPorCategoriaEMes($inicio, $fim),
            ];

        case 'ceo':
            $resumo    = adminDAL_resumoEncomendas($inicio, $fim);
            [$inicioAnt, $fimAnt] = obterIntervaloAnterior($inicio, $fim);
            $resumoAnt = adminDAL_resumoEncomendas($inicioAnt, $fimAnt);
            return [
                'inicio' => $inicio, 'fim' => $fim,
                'rotulo_periodo_anterior' => rotuloPeriodo(duracaoEmDias($inicio, $fim)),
                'resumo'           => $resumo,
                'variacao_receita' => variacaoPercentual((float) $resumo['receita'], (float) $resumoAnt['receita']),
                'top_produtos'     => adminDAL_topProdutosPorReceita($inicio, $fim),
                'receita_loja'     => adminDAL_encomendasPorLoja($inicio, $fim),
                'pedidos_por_encomenda' => adminDAL_pedidosAssistenciaPorEncomenda($inicio, $fim),
            ];

        case 'operacoes':
            return [
                'inicio' => $inicio, 'fim' => $fim,
                'encomendas_loja'     => adminDAL_encomendasPorLoja($inicio, $fim),
                'rutura_stock'        => adminDAL_taxaRupturaStock(),
                'tempo_resolucao_cat' => adminDAL_tempoResolucaoPorCat($inicio, $fim),
                'encomendas_estado'   => adminDAL_encomendasPorEstado($inicio, $fim),
                'assistencia_tipo_categoria' => adminDAL_assistenciaPorTipoECategoria($inicio, $fim),
            ];

        case 'marketing':
            return [
                'inicio' => $inicio, 'fim' => $fim,
                'novos_consumidores' => adminDAL_novosConsumidoresPorMes($inicio, $fim),
                'distribuicao_geo'   => adminDAL_distribuicaoGeograficaClientes(),
                'avaliacoes'         => adminDAL_avaliacoesMedias(),
                'conversao_carrinho' => adminDAL_taxaConversaoCarrinho(),
                'cliques_produto'    => adminDAL_cliquesPorProduto($inicio, $fim),
                'avaliacao_categoria' => adminDAL_avaliacaoMediaPorCategoria(),
            ];

        default:
            return [];
    }
}


function gerarCsv(string $tipo, array $filtros = []): string {
    [$cabecalho, $linhas] = match ($tipo) {
        'encomendas' => [
            ['ID', 'Cliente', 'Loja', 'Estado', 'Data', 'Valor total'],
            array_map(fn($e) => [
                $e['id'], $e['consumidor_nome'], $e['loja_nome'] ?? '-', $e['estado'],
                $e['data_de_criacao'], number_format((float) $e['valor_total'], 2, ',', '.'),
            ], adminDAL_listarEncomendas($filtros)),
        ],
        'assistencia' => [
            ['ID', 'Cliente', 'Produto', 'CAT', 'Tipo', 'Estado', 'Data abertura'],
            array_map(fn($p) => [
                $p['id'], $p['consumidor_nome'], $p['produto_nome'] ?? '-', $p['cat_nome'] ?? '-',
                $p['tipo'], $p['estado'], $p['data_abertura'],
            ], adminDAL_listarAssistencias($filtros)),
        ],
        'clientes' => [
            ['ID', 'Nome', 'Email', 'Telefone', 'Morada', 'Ativo', 'Data de registo'],
            array_map(fn($u) => [
                $u['id'], $u['nome'], $u['email'], $u['telefone'] ?? '-', $u['morada'] ?? '-',
                $u['ativo'] ? 'Sim' : 'Não', $u['data_criacao'],
            ], adminDAL_listarUtilizadores('consumidor')),
        ],
        'garantias' => [
            ['ID', 'Cliente', 'Produto', 'Nº série', 'Início', 'Fim', 'Estado'],
            array_map(fn($g) => [
                $g['id'], $g['consumidor_nome'] ?? '-', $g['produto_nome'], $g['numero_de_serie'],
                $g['data_inicio'], $g['data_fim'], $g['estado'],
            ], adminDAL_listarGarantias($filtros)),
        ],
        default => [[], []],
    };

    $linhasTexto = array_map(fn($linha) => implode(';', array_map('csvEscapar', $linha)), $linhas);
    $bom = "\xEF\xBB\xBF";
    return $bom . implode(';', array_map('csvEscapar', $cabecalho)) . "\r\n" . implode("\r\n", $linhasTexto);
}

function csvEscapar($valor): string {
    $valor = (string) $valor;
    if (str_contains($valor, ';') || str_contains($valor, '"') || str_contains($valor, "\n")) {
        return '"' . str_replace('"', '""', $valor) . '"';
    }
    return $valor;
}
?>
