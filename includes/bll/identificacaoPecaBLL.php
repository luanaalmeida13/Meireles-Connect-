<?php

require_once __DIR__ . '/../dal/identificacaoPecaDAL.php';
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../../config/ia.php';

function criarPedidoIdentificacaoPeca(int $consumidorId, ?array $ficheiroFoto, string $descricao): array
{
    $erros = [];

    if (!$ficheiroFoto || ($ficheiroFoto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $erros[] = 'Tens de anexar uma fotografia da peça.';
        return ['erros' => $erros, 'sucesso' => false];
    }

    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($ficheiroFoto['tmp_name']);
    if (!isset($permitidos[$mime])) {
        return ['erros' => ['A fotografia tem de ser JPG, PNG ou WEBP.'], 'sucesso' => false];
    }
    if ($ficheiroFoto['size'] > 5 * 1024 * 1024) {
        return ['erros' => ['A fotografia não pode exceder 5 MB.'], 'sucesso' => false];
    }

    $verificacao = verificarFotoPecaValida($ficheiroFoto['tmp_name'], $mime);
    if ($verificacao === false) {
        return ['erros' => ['A imagem enviada não parece ser uma fotografia de uma peça. Tira uma nova foto, bem enquadrada e com boa luz, e tenta novamente.'], 'sucesso' => false];
    }

    $caminho = guardarFotoPeca($ficheiroFoto, $permitidos[$mime], $consumidorId);
    if ($caminho === '') {
        return ['erros' => ['Não foi possível guardar a fotografia. Tenta novamente.'], 'sucesso' => false];
    }

    $id = identificacaoPecaDAL_inserir($consumidorId, $caminho, trim($descricao) !== '' ? trim($descricao) : null);
    if ($id === 0) {
        return ['erros' => ['Ocorreu um erro ao criar o pedido.'], 'sucesso' => false];
    }

    return ['erros' => [], 'sucesso' => true];
}

function obterPedidosIdentificacaoPeca(int $consumidorId): array
{
    return identificacaoPecaDAL_listarPorConsumidor($consumidorId);
}

function verificarFotoPecaValida(string $caminhoTemp, string $mime): ?bool
{
    if (MISTRAL_API_KEY === '' || MISTRAL_API_KEY === 'COLA_AQUI_A_TUA_CHAVE_MISTRAL') {
        return null;
    }

    $conteudo = @file_get_contents($caminhoTemp);
    if ($conteudo === false) {
        return null;
    }
    $imagemBase64 = 'data:' . $mime . ';base64,' . base64_encode($conteudo);

    $mensagens = [
        [
            'role' => 'system',
            'content' => 'Analisas fotografias enviadas por consumidores num portal de pós-venda de eletrodomésticos, '
                . 'para pedidos de identificação de peças. Responde APENAS com a palavra SIM ou NAO (sem mais texto). '
                . 'Responde SIM se a imagem mostrar claramente uma peça, componente, acessório ou eletrodoméstico físico e identificável. '
                . 'Responde NAO se a imagem estiver toda preta, toda branca, desfocada ao ponto de não se perceber nada, '
                . 'for uma selfie ou fotografia de uma pessoa, um documento, um ecrã, ou qualquer imagem sem relação com uma peça de eletrodoméstico.',
        ],
        [
            'role' => 'user',
            'content' => [
                ['type' => 'text', 'text' => 'Esta imagem mostra uma peça ou eletrodoméstico válido?'],
                ['type' => 'image_url', 'image_url' => $imagemBase64],
            ],
        ],
    ];

    $corpo = [
        'model'       => MISTRAL_MODEL,
        'messages'    => $mensagens,
        'temperature' => 0,
    ];

    $curl = curl_init('https://api.mistral.ai/v1/chat/completions');
    curl_setopt_array($curl, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . MISTRAL_API_KEY,
        ],
        CURLOPT_POSTFIELDS => json_encode($corpo),
    ]);
    $resposta   = curl_exec($curl);
    $erroCurl   = curl_error($curl);
    $codigoHttp = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($resposta === false || $erroCurl !== '' || $codigoHttp !== 200) {
        return null;
    }

    $dados = json_decode($resposta, true);
    $texto = strtoupper(trim($dados['choices'][0]['message']['content'] ?? ''));
    if ($texto === '') {
        return null;
    }

    return str_starts_with($texto, 'SIM');
}

function guardarFotoPeca(array $ficheiro, string $ext, int $consumidorId): string
{
    $pastaBase = dirname(__DIR__, 2) . '/uploads/pecas_identificar';
    if (!is_dir($pastaBase) && !mkdir($pastaBase, 0775, true) && !is_dir($pastaBase)) {
        return '';
    }
    $nome = 'peca_' . $consumidorId . '_' . time() . '.' . $ext;
    $destinoFisico = $pastaBase . '/' . $nome;
    if (!move_uploaded_file($ficheiro['tmp_name'], $destinoFisico)) {
        return '';
    }
    return 'uploads/pecas_identificar/' . $nome;
}
?>
