<?php

require_once __DIR__ . '/../dal/catDAL.php';
require_once __DIR__ . '/../bll/utilizadorBLL.php';
require_once __DIR__ . '/../bll/pedidoAssistenciaBLL.php';
require_once __DIR__ . '/../session.php';


function atualizarPerfilCat(int $id, array $dados, ?array $ficheiroFoto): array {
    return atualizarPerfilUtilizador($id, $dados, $ficheiroFoto);
}


const CAT_ESTADOS_ASSISTENCIA = ['aberto', 'em_diagnostico', 'em_reparacao', 'concluido', 'fechado'];

function obterAssistenciasDoCat(int $catId): array {
    return catDAL_listarAssistencias($catId);
}

function obterAssistenciaDoCat(int $id, int $catId): ?array {
    return catDAL_obterAssistencia($id, $catId);
}

function atualizarEstadoAssistenciaCat(int $id, int $catId, string $estado, string $resumo): array {
    $erros = [];

    if (!in_array($estado, CAT_ESTADOS_ASSISTENCIA, true)) {
        $erros[] = 'Estado inválido.';
    }
    if ($estado === 'concluido' && trim($resumo) === '') {
        $erros[] = 'Adiciona um resumo da assistência prestada para concluir o pedido.';
    }
    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $ok = catDAL_atualizarEstadoAssistencia($id, $catId, $estado, trim($resumo) !== '' ? trim($resumo) : null);
    if (!$ok) {
        return ['erros' => ['Ocorreu um erro ao atualizar o pedido.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}


function obterPedidosIdentificacaoPecaParaCat(): array {
    return catDAL_listarPedidosIdentificacaoPeca();
}

function obterPedidoIdentificacaoPecaParaCat(int $id): ?array {
    return catDAL_obterPedidoIdentificacaoPeca($id);
}

function obterPecasParaIdentificacao(): array {
    return catDAL_listarPecas();
}

function responderIdentificacaoPecaCat(int $id, int $catId, ?int $pecaId, string $resposta): array {
    $erros = [];
    $resposta = trim($resposta);

    if (!$pecaId && $resposta === '') {
        $erros[] = 'Seleciona a peça identificada ou descreve a identificação.';
        return ['erros' => $erros, 'sucesso' => false];
    }

    $ok = catDAL_responderIdentificacaoPeca($id, $catId, 'identificada', $pecaId ?: null, $resposta !== '' ? $resposta : null);
    if (!$ok) {
        return ['erros' => ['Ocorreu um erro ao responder ao pedido.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

function rejeitarIdentificacaoPecaCat(int $id, int $catId, string $motivo): array {
    $ok = catDAL_responderIdentificacaoPeca($id, $catId, 'rejeitada', null, trim($motivo) !== '' ? trim($motivo) : null);
    if (!$ok) {
        return ['erros' => ['Ocorreu um erro ao rejeitar o pedido.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}


function obterAvaliacoesDoCat(int $catId): array {
    return catDAL_listarAvaliacoes($catId);
}

function obterResumoAvaliacoesDoCat(int $catId): array {
    return catDAL_resumoAvaliacoes($catId);
}


function rotuloMes(string $anoMes): string {
    $meses = ['01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr', '05' => 'Mai', '06' => 'Jun',
              '07' => 'Jul', '08' => 'Ago', '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez'];
    [$ano, $mes] = explode('-', $anoMes);
    return ($meses[$mes] ?? $mes) . '/' . substr($ano, 2);
}

function obterDashboardCat(int $catId): array {
    return [
        'porMes'      => catDAL_assistenciasPorMes($catId),
        'porEstado'   => catDAL_assistenciasPorEstado($catId),
        'categorias'  => catDAL_categoriasMaisFrequentes($catId),
        'pecas'       => catDAL_pecasMaisIdentificadas(),
        'avaliacoes'  => catDAL_resumoAvaliacoes($catId),
    ];
}
?>
