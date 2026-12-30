<?php

require_once __DIR__ . '/../dal/perguntaDAL.php';
require_once __DIR__ . '/../../config/mail.php';
require_once __DIR__ . '/../session.php';

function criarPergunta(?int $consumidorId, string $nome, string $email, string $assunto, string $mensagem): array {
    $nome    = trim($nome);
    $email   = trim($email);
    $assunto = trim($assunto);
    $mensagem = trim($mensagem);

    $erros = [];
    if ($nome === '') {
        $erros[] = 'Indica o teu nome.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indica um email válido.';
    }
    if ($assunto === '') {
        $erros[] = 'Indica o assunto da tua pergunta.';
    }
    if ($mensagem === '' || mb_strlen($mensagem) < 5) {
        $erros[] = 'Escreve a tua mensagem (mínimo 5 caracteres).';
    }
    if (!empty($erros)) {
        return $erros;
    }

    $id = perguntaDAL_inserir($consumidorId, $nome, $email, $assunto, $mensagem);
    if ($id === 0) {
        return ['Ocorreu um erro ao enviar o teu pedido. Tenta novamente.'];
    }

    $corpo = '
        <p>Olá ' . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . ',</p>
        <p>A Meireles agradece a tua pergunta! 😊 Já a recebemos e a nossa equipa vai analisá-la com todo o carinho.</p>
        <p>Iremos responder-te o mais rápido possível, diretamente para este email.</p>
        <p><strong>Assunto:</strong> ' . htmlspecialchars($assunto, ENT_QUOTES, 'UTF-8') . '</p>
        <p><strong>A tua mensagem:</strong><br>' . nl2br(htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8')) . '</p>
        <p>Até já,<br>Equipa Meireles Connect</p>
    ';
    enviarEmail($email, $nome, 'Recebemos a tua pergunta — Meireles Connect', $corpo);

    return [];
}

function obterPerguntasAdmin(): array {
    return perguntaDAL_listarTodas();
}

function responderPergunta(int $id, string $resposta): bool {
    $resposta = trim($resposta);
    if ($resposta === '') {
        return false;
    }

    $pergunta = perguntaDAL_obterPorId($id);
    if ($pergunta === null) {
        return false;
    }

    if (!perguntaDAL_responder($id, $resposta)) {
        return false;
    }

    $corpo = '
        <p>Olá ' . htmlspecialchars($pergunta['nome'], ENT_QUOTES, 'UTF-8') . ',</p>
        <p>Temos uma resposta para a tua pergunta sobre "<strong>' . htmlspecialchars($pergunta['assunto'], ENT_QUOTES, 'UTF-8') . '</strong>":</p>
        <p>' . nl2br(htmlspecialchars($resposta, ENT_QUOTES, 'UTF-8')) . '</p>
        <p>Obrigado por contactares a Meireles!<br>Equipa Meireles Connect</p>
    ';
    enviarEmail($pergunta['email'], $pergunta['nome'], 'Resposta à tua pergunta — Meireles Connect', $corpo);

    return true;
}
?>
