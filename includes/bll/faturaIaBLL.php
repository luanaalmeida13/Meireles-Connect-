<?php

require_once __DIR__ . '/../../config/ia.php';
require_once __DIR__ . '/garantiaBLL.php';
require_once __DIR__ . '/../dal/garantiaDAL.php';

const FATURA_TIPOS_PERMITIDOS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const FATURA_TAMANHO_MAX = 8 * 1024 * 1024;

function pastaTemporariaFaturas(): string {
    $pasta = dirname(__DIR__, 2) . '/uploads/faturas_tmp';
    if (!is_dir($pasta)) {
        mkdir($pasta, 0775, true);
    }
    return $pasta;
}

function guardarFaturaTemporaria(?array $ficheiro): array {
    if (!$ficheiro || ($ficheiro['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['erro' => 'Tens de carregar uma fotografia da fatura.'];
    }
    $mime = mime_content_type($ficheiro['tmp_name']);
    if (!isset(FATURA_TIPOS_PERMITIDOS[$mime])) {
        return ['erro' => 'A fotografia tem de ser JPG, PNG ou WEBP.'];
    }
    if ($ficheiro['size'] > FATURA_TAMANHO_MAX) {
        return ['erro' => 'A fotografia não pode exceder 8 MB.'];
    }

    $ext    = FATURA_TIPOS_PERMITIDOS[$mime];
    $token  = bin2hex(random_bytes(16));
    $destino = pastaTemporariaFaturas() . '/' . $token . '.' . $ext;

    if (!move_uploaded_file($ficheiro['tmp_name'], $destino)) {
        return ['erro' => 'Não foi possível guardar a fotografia. Tenta novamente.'];
    }

    return ['token' => $token, 'caminho' => $destino, 'mime' => $mime, 'ext' => $ext];
}

function caminhoFaturaTemporariaPorToken(string $token): ?array {
    if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
        return null;
    }
    foreach (FATURA_TIPOS_PERMITIDOS as $mime => $ext) {
        $caminho = pastaTemporariaFaturas() . '/' . $token . '.' . $ext;
        if (is_file($caminho)) {
            return ['caminho' => $caminho, 'mime' => $mime, 'ext' => $ext];
        }
    }
    return null;
}

function iaExtrairDadosFatura(string $caminho, string $mime): array {
    if (MISTRAL_API_KEY === '' || MISTRAL_API_KEY === 'COLA_AQUI_A_TUA_CHAVE_MISTRAL') {
        return ['erro' => 'A chave da API Mistral ainda não foi configurada (config/ia.php).'];
    }

    $imagemBase64 = base64_encode(file_get_contents($caminho));
    $dataUri = "data:$mime;base64,$imagemBase64";

    $prompt = 'Esta imagem é uma fatura ou recibo de compra de um eletrodoméstico. '
        . 'Extrai exclusivamente os seguintes dados e devolve APENAS um objeto JSON válido, '
        . 'sem texto adicional, sem markdown, com exatamente estas chaves: '
        . '"data_venda" (data de compra no formato YYYY-MM-DD, ou null se não encontrares), '
        . '"modelo" (modelo do equipamento tal como aparece na fatura, ou null), '
        . '"numero_de_serie" (número de série do equipamento, ou null). '
        . 'Se não conseguires ler algum campo com confiança, usa null nesse campo.';

    $corpo = [
        'model'    => MISTRAL_MODEL,
        'messages' => [[
            'role'    => 'user',
            'content' => [
                ['type' => 'text', 'text' => $prompt],
                ['type' => 'image_url', 'image_url' => $dataUri],
            ],
        ]],
        'temperature'     => 0,
        'response_format' => ['type' => 'json_object'],
    ];

    $curl = curl_init('https://api.mistral.ai/v1/chat/completions');
    curl_setopt_array($curl, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . MISTRAL_API_KEY,
        ],
        CURLOPT_POSTFIELDS     => json_encode($corpo),
    ]);
    $resposta   = curl_exec($curl);
    $erroCurl   = curl_error($curl);
    $codigoHttp = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($resposta === false || $erroCurl !== '') {
        return ['erro' => 'Não foi possível contactar o serviço de IA. Tenta novamente.'];
    }
    if ($codigoHttp !== 200) {
        return ['erro' => 'O serviço de IA devolveu um erro ao analisar a fatura.'];
    }

    $dados = json_decode($resposta, true);
    $texto = $dados['choices'][0]['message']['content'] ?? null;
    if ($texto === null) {
        return ['erro' => 'Resposta inesperada do serviço de IA.'];
    }

    $extraido = json_decode(trim($texto), true);
    if (!is_array($extraido)) {
        return ['erro' => 'Não foi possível interpretar os dados extraídos da fatura.'];
    }

    return [
        'data_venda'      => $extraido['data_venda'] ?? null,
        'modelo'          => $extraido['modelo'] ?? null,
        'numero_de_serie' => $extraido['numero_de_serie'] ?? null,
    ];
}

function processarLeituraFatura(?array $ficheiro): array {
    $guardado = guardarFaturaTemporaria($ficheiro);
    if (isset($guardado['erro'])) {
        return ['erros' => [$guardado['erro']], 'sucesso' => false];
    }

    $extraido = iaExtrairDadosFatura($guardado['caminho'], $guardado['mime']);
    if (isset($extraido['erro'])) {
        @unlink($guardado['caminho']);
        return ['erros' => [$extraido['erro']], 'sucesso' => false];
    }

    return [
        'erros'   => [],
        'sucesso' => true,
        'token'   => $guardado['token'],
        'dados'   => $extraido,
    ];
}

function confirmarGarantiaPorFatura(int $consumidorId, string $token, string $numeroSerie): array {
    $numeroSerie = trim($numeroSerie);
    if ($numeroSerie === '') {
        return ['erros' => ['Indica o número de série do produto.'], 'sucesso' => false];
    }

    $temp = caminhoFaturaTemporariaPorToken($token);
    if ($temp === null) {
        return ['erros' => ['A fotografia da fatura expirou. Carrega-a novamente.'], 'sucesso' => false];
    }

    $pu = garantiaDAL_obterProdutoUnicoPorSerie($numeroSerie);
    if ($pu === null) {
        return ['erros' => ['Não existe nenhum produto com esse número de série.'], 'sucesso' => false];
    }
    if (garantiaDAL_existeParaProdutoUnico((int) $pu['produto_unico_id'])) {
        return ['erros' => ['Já existe uma garantia registada para este número de série.'], 'sucesso' => false];
    }
    if (empty($pu['data_venda'])) {
        return ['erros' => ['Este produto não tem data de venda registada; contacta o apoio.'], 'sucesso' => false];
    }

    $inicio = new DateTime($pu['data_venda']);
    $fim    = (clone $inicio)->modify('+3 years');

    $destinoRel = moverFaturaTemporariaParaDefinitiva($temp['caminho'], $temp['ext'], (int) $pu['produto_unico_id']);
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

function moverFaturaTemporariaParaDefinitiva(string $caminhoTmp, string $ext, int $produtoUnicoId): ?string {
    $pastaBase = dirname(__DIR__, 2) . '/uploads/faturas';
    if (!is_dir($pastaBase) && !mkdir($pastaBase, 0775, true) && !is_dir($pastaBase)) {
        return null;
    }
    $nome = 'fatura_' . $produtoUnicoId . '_' . time() . '.' . $ext;
    $destinoFisico = $pastaBase . '/' . $nome;

    if (!rename($caminhoTmp, $destinoFisico)) {
        return null;
    }
    return 'uploads/faturas/' . $nome;
}
?>
