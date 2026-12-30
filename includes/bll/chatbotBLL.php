<?php

require_once __DIR__ . '/../../config/ia.php';
require_once __DIR__ . '/../dal/catalogoDAL.php';

const CHATBOT_HISTORICO_MAX = 12;

function chatbotContextoCatalogo(): string {
    $produtos = CatalogoDAL::getProdutos();
    if (!$produtos) {
        return 'Não há produtos disponíveis de momento.';
    }

    $linhas = [];
    foreach ($produtos as $p) {
        $linhas[] = sprintf(
            '- %s (%s, %s): %s, eficiência %s, %s €',
            $p['nome'],
            $p['categoria'] ?? '—',
            $p['marca'] ?? '—',
            $p['modelo'] ?? '—',
            $p['eficiencia_energetica'] ?? '—',
            $p['preco_unitario'] ?? '—'
        );
    }
    return implode("\n", $linhas);
}

function chatbotPromptSistema(): string {
    return "És o Meirelinho, o assistente virtual da Meireles Connect, um portal de pós-venda de eletrodomésticos "
        . "(fogões, placas, fornos, exaustores, máquinas de lavar) da marca portuguesa Meireles. "
        . "Respondes sempre em português de Portugal, de forma simpática, curta e direta. "
        . "Ajudas os utilizadores a: encontrar produtos no catálogo, perceber avarias comuns e sugerir primeiros passos, "
        . "explicar como ativar/consultar garantias (garantia de 3 anos, pode ser ativada com foto da fatura), "
        . "encontrar peças de substituição, pedir assistência técnica (formulário de contactos ou 808 200 200, Seg-Sex 9h-19h), "
        . "e explicar funcionalidades do site (área de cliente, comparação de produtos, estado de reparação, etc.). "
        . "Se não souberes responder com confiança, sugere contactar a equipa de apoio. "
        . "Não inventes preços, modelos ou políticas que não estejam no contexto fornecido.\n\n"
        . "Catálogo atual de produtos:\n" . chatbotContextoCatalogo();
}

function chatbotResponder(string $mensagem, array $historico = []): array {
    $mensagem = trim($mensagem);
    if ($mensagem === '') {
        return ['erro' => 'Escreve uma mensagem.'];
    }
    if (MISTRAL_API_KEY === '' || MISTRAL_API_KEY === 'COLA_AQUI_A_TUA_CHAVE_MISTRAL') {
        return ['erro' => 'O assistente virtual ainda não foi configurado (config/ia.php).'];
    }

    $historico = array_slice($historico, -CHATBOT_HISTORICO_MAX);
    $mensagens = [['role' => 'system', 'content' => chatbotPromptSistema()]];
    foreach ($historico as $m) {
        if (($m['role'] ?? '') === 'user' || ($m['role'] ?? '') === 'assistant') {
            $mensagens[] = ['role' => $m['role'], 'content' => (string) ($m['content'] ?? '')];
        }
    }
    $mensagens[] = ['role' => 'user', 'content' => $mensagem];

    $corpo = [
        'model'       => MISTRAL_MODEL,
        'messages'    => $mensagens,
        'temperature' => 0.4,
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

    if ($resposta === false || $erroCurl !== '') {
        return ['erro' => 'Não foi possível contactar o assistente virtual. Tenta novamente.'];
    }
    if ($codigoHttp !== 200) {
        return ['erro' => 'O assistente virtual está indisponível de momento.'];
    }

    $dados = json_decode($resposta, true);
    $texto = $dados['choices'][0]['message']['content'] ?? null;
    if ($texto === null) {
        return ['erro' => 'Resposta inesperada do assistente virtual.'];
    }

    return ['resposta' => trim($texto)];
}
?>
