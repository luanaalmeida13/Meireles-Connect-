<?php

const GEO_CIDADES_COORDENADAS = [
    'lisboa'            => [38.7223, -9.1393],
    'porto'             => [41.1579, -8.6291],
    'braga'             => [41.5454, -8.4265],
    'coimbra'           => [40.2033, -8.4103],
    'faro'              => [37.0194, -7.9304],
    'aveiro'            => [40.6443, -8.6455],
    'viseu'             => [40.6566, -7.9122],
    'guimaraes'         => [41.4425, -8.2918],
    'evora'             => [38.5667, -7.9000],
    'setubal'           => [38.5244, -8.8882],
    'viana do castelo'  => [41.6932, -8.8329],
    'santarem'          => [39.2362, -8.6857],
    'gandra'            => [41.2168, -8.3305],
    'paredes'           => [41.2075, -8.3309],
];

function geo_normalizarTexto(string $texto): string {
    $texto = mb_strtolower($texto);
    $mapa = ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e',
             'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c'];
    return strtr($texto, $mapa);
}

function geo_coordenadasDaMorada(string $morada): ?array {
    $moradaNormalizada = geo_normalizarTexto($morada);
    $cidadesPorTamanho = array_keys(GEO_CIDADES_COORDENADAS);
    usort($cidadesPorTamanho, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));

    foreach ($cidadesPorTamanho as $cidade) {
        if (preg_match('/\b' . preg_quote($cidade, '/') . '\b/', $moradaNormalizada)) {
            return GEO_CIDADES_COORDENADAS[$cidade];
        }
    }
    return null;
}

function geo_extrairNomeCidade(string $morada): ?string {
    $moradaNormalizada = geo_normalizarTexto($morada);
    $cidadesPorTamanho = array_keys(GEO_CIDADES_COORDENADAS);
    usort($cidadesPorTamanho, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));

    foreach ($cidadesPorTamanho as $cidade) {
        if (preg_match('/\b' . preg_quote($cidade, '/') . '\b/', $moradaNormalizada)) {
            return mb_convert_case($cidade, MB_CASE_TITLE, 'UTF-8');
        }
    }
    return null;
}

function geo_distanciaKm(float $lat1, float $lon1, float $lat2, float $lon2): float {
    $raioTerraKm = 6371;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
    return $raioTerraKm * 2 * atan2(sqrt($a), sqrt(1 - $a));
}
?>
