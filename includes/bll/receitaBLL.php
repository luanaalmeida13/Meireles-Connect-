<?php

require_once __DIR__ . '/../dal/receitaDAL.php';
require_once __DIR__ . '/adminBLL.php';

function gerarSlugReceita(string $titulo): string {
    $slug = strtolower(trim($titulo));
    $slug = str_replace(['á', 'à', 'â', 'ã', 'ä', 'é', 'è', 'ê', 'ë', 'í', 'ì', 'î', 'ï', 'ó', 'ò', 'ô', 'õ', 'ö', 'ú', 'ù', 'û', 'ü', 'ç'],
                         ['a', 'a', 'a', 'a', 'a', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'c'], $slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    $base = $slug ?: 'receita';
    $final = $base;
    $i = 2;
    while (receitaDAL_slugExiste($final)) {
        $final = $base . '-' . $i;
        $i++;
    }
    return $final;
}

function criarReceita(array $dados, ?array $ficheiroVideo, ?array $ficheiroImagem): array {
    $titulo = trim($dados['titulo'] ?? '');
    $meta   = trim($dados['meta'] ?? '');
    $ingredientes = trim($dados['ingredientes'] ?? '');
    $passos       = trim($dados['passos'] ?? '');

    $erros = [];
    if ($titulo === '') $erros[] = 'Indica o título da receita.';
    if ($meta === '') $erros[] = 'Indica a meta (ex: "Forno · 45 min · Fácil").';
    if ($ingredientes === '') $erros[] = 'Indica pelo menos um ingrediente (um por linha).';
    if ($passos === '') $erros[] = 'Indica pelo menos um passo (um por linha).';

    $videoPath = $ficheiroVideo ? guardarVideoConteudo($ficheiroVideo) : null;
    if ($videoPath === null) {
        $erros[] = 'Carrega um vídeo válido (mp4, webm ou ogg, até 40 MB).';
    }

    $imagemPath = $ficheiroImagem ? guardarFotoCatalogo($ficheiroImagem, 'receitas', 'receita') : null;
    if ($imagemPath === null) {
        $erros[] = 'Carrega uma imagem de capa válida (jpg, png ou webp, até 4 MB).';
    }

    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $id = receitaDAL_inserir([
        'slug'         => gerarSlugReceita($titulo),
        'titulo'       => $titulo,
        'meta'         => $meta,
        'video'        => $videoPath,
        'imagem'       => $imagemPath,
        'ingredientes' => $ingredientes,
        'passos'       => $passos,
    ]);

    return $id > 0
        ? ['erros' => [], 'sucesso' => true]
        : ['erros' => ['Ocorreu um erro ao guardar a receita.'], 'sucesso' => false];
}
?>
