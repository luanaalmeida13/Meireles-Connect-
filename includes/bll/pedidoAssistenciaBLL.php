<?php

require_once __DIR__ . '/../dal/pedidoassistenciaDAL.php';
require_once __DIR__ . '/../session.php';

function obterAssistenciasDoConsumidor(int $consumidorId): array {
    return pedidoAssistenciaDAL_listarPorConsumidor($consumidorId);
}

function obterAssistencia(int $id, int $consumidorId): ?array {
    return pedidoAssistenciaDAL_obterPorId($id, $consumidorId);
}

function obterProdutosParaPedido(int $consumidorId): array {
    return pedidoAssistenciaDAL_listarProdutosDoConsumidor($consumidorId);
}

function rotuloEstadoAssistencia(string $estado): string {
    $rotulos = [
        'aberto'         => 'Aberto',
        'em_diagnostico' => 'Em diagnóstico',
        'em_reparacao'   => 'Em reparação',
        'concluido'      => 'Concluído',
        'fechado'        => 'Fechado',
    ];
    return $rotulos[$estado] ?? ucfirst($estado);
}

const ASSISTENCIA_SEQUENCIA = ['aberto', 'em_diagnostico', 'em_reparacao', 'concluido'];

function obterTimelineAssistencia(string $estadoAtual): array {
    $passos = [];

    if ($estadoAtual === 'fechado') {
        foreach (ASSISTENCIA_SEQUENCIA as $estado) {
            $passos[] = ['nome' => rotuloEstadoAssistencia($estado), 'situacao' => 'done'];
        }
        $passos[] = ['nome' => 'Fechado', 'situacao' => 'done'];
        return $passos;
    }

    $indiceAtual = array_search($estadoAtual, ASSISTENCIA_SEQUENCIA, true);
    $indiceAtual = $indiceAtual === false ? 0 : $indiceAtual;

    foreach (ASSISTENCIA_SEQUENCIA as $i => $estado) {
        if ($i < $indiceAtual || $estadoAtual === 'concluido') {
            $situacao = 'done';
        } elseif ($i === $indiceAtual) {
            $situacao = 'active';
        } else {
            $situacao = 'pendente';
        }
        $passos[] = ['nome' => rotuloEstadoAssistencia($estado), 'situacao' => $situacao];
    }
    return $passos;
}

function criarPedidoAssistencia(int $consumidorId, array $dados, ?array $ficheiroFoto): array {
    $erros = [];

    $produtoId = (int) ($dados['produto_id'] ?? 0);
    $tipo      = $dados['tipo'] ?? 'reparacao';
    $descricao = trim($dados['descricao_problema'] ?? '');

    if ($produtoId <= 0) {
        $erros[] = 'Seleciona o equipamento em questão.';
    }
    if (!in_array($tipo, ['reparacao', 'sinistro'], true)) {
        $erros[] = 'Tipo de pedido inválido.';
    }
    if ($descricao === '' || mb_strlen($descricao) < 10) {
        $erros[] = 'Descreve o problema com pelo menos 10 caracteres.';
    }

    $caminhoFoto = '';
    if ($ficheiroFoto && ($ficheiroFoto['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = mime_content_type($ficheiroFoto['tmp_name']);
        if (!isset($permitidos[$mime])) {
            $erros[] = 'A fotografia tem de ser JPG, PNG ou WEBP.';
        } elseif ($ficheiroFoto['size'] > 5 * 1024 * 1024) {
            $erros[] = 'A fotografia não pode exceder 5 MB.';
        } else {
            $caminhoFoto = guardarFotoAssistencia($ficheiroFoto, $permitidos[$mime], $consumidorId);
            if ($caminhoFoto === '') {
                $erros[] = 'Não foi possível guardar a fotografia. Tenta novamente.';
            }
        }
    }

    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $id = pedidoAssistenciaDAL_inserir([
        'consumidor_id'       => $consumidorId,
        'produto_id'          => $produtoId,
        'tipo'                => $tipo,
        'descricao_problema'  => $descricao,
        'foto'                => $caminhoFoto,
        'estado'              => 'aberto',
    ]);

    if ($id === 0) {
        return ['erros' => ['Ocorreu um erro ao criar o pedido.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

function avaliarAssistencia(int $consumidorId, int $pedidoId, array $dados): array {
    $erros = [];

    $pedido = pedidoAssistenciaDAL_obterPorId($pedidoId, $consumidorId);
    if (!$pedido) {
        return ['erros' => ['Pedido de assistência não encontrado.'], 'sucesso' => false];
    }
    if (!in_array($pedido['estado'], ['concluido', 'fechado'], true)) {
        $erros[] = 'Só é possível avaliar pedidos já concluídos.';
    }
    if ($pedido['avaliacao_pontuacao'] !== null) {
        $erros[] = 'Este pedido já foi avaliado.';
    }

    $pontuacao = (int) ($dados['pontuacao'] ?? 0);
    if ($pontuacao < 1 || $pontuacao > 5) {
        $erros[] = 'Escolhe uma pontuação entre 1 e 5.';
    }

    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $comentario = trim($dados['comentario'] ?? '');
    $ok = pedidoAssistenciaDAL_inserirAvaliacao($consumidorId, $pedidoId, $pontuacao, $comentario !== '' ? $comentario : null);

    return $ok ? ['erros' => [], 'sucesso' => true] : ['erros' => ['Ocorreu um erro ao guardar a avaliação.'], 'sucesso' => false];
}

function guardarFotoAssistencia(array $ficheiro, string $ext, int $consumidorId): string {
    $pastaBase = dirname(__DIR__, 2) . '/uploads/assistencias';
    if (!is_dir($pastaBase) && !mkdir($pastaBase, 0775, true) && !is_dir($pastaBase)) {
        return '';
    }
    $nome = 'assistencia_' . $consumidorId . '_' . time() . '.' . $ext;
    $destinoFisico = $pastaBase . '/' . $nome;
    if (!move_uploaded_file($ficheiro['tmp_name'], $destinoFisico)) {
        return '';
    }
    return 'uploads/assistencias/' . $nome;
}
?>
