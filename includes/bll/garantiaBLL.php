<?php

require_once __DIR__ . '/../dal/garantiaDAL.php';
require_once __DIR__ . '/../session.php';

function obterGarantiasDoConsumidor(int $consumidorId): array {
    $linhas = garantiaDAL_listarPorConsumidor($consumidorId);

    $hoje = new DateTime('today');

    foreach ($linhas as &$g) {
        $fim = new DateTime($g['data_fim']);
        $g['expirada']        = $fim < $hoje;
        $g['dias_restantes']  = (int) $hoje->diff($fim)->format('%r%a');
        $g['estado_garantia'] = $g['expirada'] ? 'expirada' : 'ativa';
    }
    unset($g);

    return $linhas;
}

function rotuloExtensao(string $estado): string {
    switch ($estado) {
        case 'ativa':  return 'Extensão ativa';
        case 'pedida': return 'Extensão pedida';
        default:       return 'Sem extensão';
    }
}

function registarGarantia(int $consumidorId, string $numeroSerie, ?array $ficheiroFatura): array {
    $erros = [];

    $numeroSerie = trim($numeroSerie);
    if ($numeroSerie === '') {
        $erros[] = 'Indica o número de série do produto.';
    }

    if (!$ficheiroFatura || ($ficheiroFatura['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $erros[] = 'Tens de anexar uma foto/PDF da fatura.';
    }

    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $pu = garantiaDAL_obterProdutoUnicoPorSerie($numeroSerie);
    if ($pu === null) {
        return ['erros' => ['Não existe nenhum produto com esse número de série.'], 'sucesso' => false];
    }

    if (garantiaDAL_existeParaProdutoUnico((int) $pu['produto_unico_id'])) {
        return ['erros' => ['Já existe uma garantia registada para este número de série.'], 'sucesso' => false];
    }

    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
    $tmp  = $ficheiroFatura['tmp_name'];
    $mime = mime_content_type($tmp);
    if (!isset($permitidos[$mime])) {
        return ['erros' => ['A fatura tem de ser JPG, PNG ou PDF.'], 'sucesso' => false];
    }
    if ($ficheiroFatura['size'] > 5 * 1024 * 1024) {
        return ['erros' => ['A fatura não pode exceder 5 MB.'], 'sucesso' => false];
    }

    if (empty($pu['data_venda'])) {
        return ['erros' => ['Este produto não tem data de venda registada; contacta o apoio.'], 'sucesso' => false];
    }
    $inicio = new DateTime($pu['data_venda']);
    $fim    = (clone $inicio)->modify('+3 years');

    $destinoRel = guardarFicheiroFatura($ficheiroFatura, $permitidos[$mime], (int) $pu['produto_unico_id']);
    if ($destinoRel === null) {
        return ['erros' => ['Não foi possível guardar a fatura. Tenta novamente.'], 'sucesso' => false];
    }

    $id = garantiaDAL_inserir([
        'produto_unico_id' => (int) $pu['produto_unico_id'],
        'consumidor_id'    => $consumidorId,
        'data_inicio'      => $inicio->format('Y-m-d'),
        'data_fim'         => $fim->format('Y-m-d'),
        'estado'           => 'pedida',
        'estado_extensao'  => 'sem_extensao',
        'fatura'           => $destinoRel,
    ]);

    if ($id === 0) {
        return ['erros' => ['Ocorreu um erro ao criar a garantia.'], 'sucesso' => false];
    }

    return ['erros' => [], 'sucesso' => true];
}

function guardarFicheiroFatura(array $ficheiro, string $ext, int $produtoUnicoId): ?string {
    $pastaBase = dirname(__DIR__, 2) . '/uploads/faturas';
    if (!is_dir($pastaBase) && !mkdir($pastaBase, 0775, true) && !is_dir($pastaBase)) {
        return null;
    }
    $nome = 'fatura_' . $produtoUnicoId . '_' . time() . '.' . $ext;
    $destinoFisico = $pastaBase . '/' . $nome;

    if (!move_uploaded_file($ficheiro['tmp_name'], $destinoFisico)) {
        return null;
    }
    return 'uploads/faturas/' . $nome;
}

function pedirExtensaoGarantia(int $consumidorId, int $garantiaId): array {
    if ($garantiaId <= 0) {
        return ['erros' => ['Garantia inválida.'], 'sucesso' => false];
    }
    $ok = garantiaDAL_pedirExtensao($garantiaId, $consumidorId);
    if (!$ok) {
        return ['erros' => ['Não foi possível pedir a extensão desta garantia.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

function cancelarExtensaoGarantia(int $consumidorId, int $garantiaId): array {
    if ($garantiaId <= 0) {
        return ['erros' => ['Garantia inválida.'], 'sucesso' => false];
    }
    $ok = garantiaDAL_cancelarExtensao($garantiaId, $consumidorId);
    if (!$ok) {
        return ['erros' => ['Não foi possível cancelar o pedido de extensão.'], 'sucesso' => false];
    }
    return ['erros' => [], 'sucesso' => true];
}

function obterExtensoesDisponiveis(): array {
    return garantiaDAL_listarExtensoesDisponiveis();
}

function submeterExtensaoGarantia(int $consumidorId, int $garantiaId, int $extensaoId): array {
    if ($garantiaId <= 0 || $extensaoId <= 0) {
        return ['erros' => ['Dados inválidos.'], 'sucesso' => false];
    }

    $garantia = garantiaDAL_obterParaExtensao($garantiaId, $consumidorId);
    if ($garantia === null) {
        return ['erros' => ['Esta garantia não está disponível para extensão.'], 'sucesso' => false];
    }

    $extensoes = garantiaDAL_listarExtensoesDisponiveis();
    $ids = array_column($extensoes, 'id');
    if (!in_array($extensaoId, $ids, true)) {
        return ['erros' => ['Extensão escolhida não existe ou não está ativa.'], 'sucesso' => false];
    }

    $ok = garantiaDAL_registarExtensao($garantiaId, $extensaoId);
    if (!$ok) {
        return ['erros' => ['Não foi possível registar a extensão. Tenta novamente.'], 'sucesso' => false];
    }

    return ['erros' => [], 'sucesso' => true];
}
?>