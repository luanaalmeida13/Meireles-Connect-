<?php

require_once __DIR__ . '/../dal/produtoDAL.php';
require_once __DIR__ . '/../dal/pecaDAL.php';

define('IA_IDENTIFICAR_URL', (getenv('AI_API_URL') ?: 'http://localhost:8000') . '/identificar');

function iaIdentificarFoto(array $ficheiro): array {
    if (($ficheiro['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['erro' => 'Tens de carregar uma fotografia válida.'];
    }

    $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
    $mime = mime_content_type($ficheiro['tmp_name']);
    if (!in_array($mime, $permitidos, true)) {
        return ['erro' => 'A foto tem de ser JPG, PNG ou WEBP.'];
    }
    if ($ficheiro['size'] > 8 * 1024 * 1024) {
        return ['erro' => 'A foto não pode exceder 8 MB.'];
    }

    $curl = curl_init(IA_IDENTIFICAR_URL);
    curl_setopt_array($curl, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_POSTFIELDS     => [
            'imagem' => new CURLFile($ficheiro['tmp_name'], $mime, $ficheiro['name']),
        ],
    ]);
    $resposta   = curl_exec($curl);
    $erroCurl   = curl_error($curl);
    $codigoHttp = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($resposta === false || $erroCurl !== '') {
        return ['erro' => 'Não foi possível contactar o serviço de identificação por IA.'];
    }
    if ($codigoHttp !== 200) {
        return ['erro' => 'O serviço de identificação por IA devolveu um erro.'];
    }

    $dados = json_decode($resposta, true);
    if (!is_array($dados) || !isset($dados['modelo'])) {
        return ['erro' => 'Resposta inválida do serviço de identificação por IA.'];
    }

    return [
        'modelo'    => $dados['modelo'],
        'confianca' => (float) ($dados['confianca'] ?? 0),
    ];
}

function identificarModeloEListarPecas(array $ficheiro): array {
    $resultadoIa = iaIdentificarFoto($ficheiro);
    if (isset($resultadoIa['erro'])) {
        return ['erros' => [$resultadoIa['erro']], 'sucesso' => false];
    }

    $modelo    = $resultadoIa['modelo'];
    $confianca = $resultadoIa['confianca'];

    $produto = produtoDAL_obterPorModelo($modelo);
    if ($produto === null) {
        return [
            'erros'     => [],
            'sucesso'   => true,
            'modelo'    => $modelo,
            'confianca' => $confianca,
            'produto'   => null,
            'pecas'     => [],
        ];
    }

    $pecas = pecaDAL_listarPorProdutoId((int) $produto['id']);

    return [
        'erros'     => [],
        'sucesso'   => true,
        'modelo'    => $modelo,
        'confianca' => $confianca,
        'produto'   => $produto,
        'pecas'     => $pecas,
    ];
}
?>
