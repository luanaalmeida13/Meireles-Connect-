<?php

require_once __DIR__ . '/../dal/sugestaoDAL.php';
require_once __DIR__ . '/../session.php';

function criarSugestao(int $consumidorId, string $mensagem): array {
    $mensagem = trim($mensagem);
    if ($mensagem === '' || mb_strlen($mensagem) < 5) {
        return ['erros' => ['Escreve a tua sugestão (mínimo 5 caracteres).'], 'sucesso' => false];
    }
    if (mb_strlen($mensagem) > 2000) {
        return ['erros' => ['A sugestão não pode exceder 2000 caracteres.'], 'sucesso' => false];
    }

    $id = sugestaoDAL_inserir($consumidorId, $mensagem);
    return $id > 0
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao enviar a sugestão.'], 'sucesso' => false];
}

function obterSugestoesDoConsumidor(int $consumidorId): array {
    return sugestaoDAL_listarPorConsumidor($consumidorId);
}

function obterSugestoesAdmin(): array {
    return sugestaoDAL_listarTodas();
}
?>
