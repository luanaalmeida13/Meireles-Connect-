<?php
require_once '../includes/dal/catalogoDAL.php';

class CatalogoBLL {


    public static function listarProdutos(?string $categoria = null): array {
        $categoria = $categoria ? trim($categoria) : null;
        return CatalogoDAL::getProdutos($categoria ?: null);
    }

    public static function listarCategorias(): array {
        return CatalogoDAL::getCategorias();
    }

    public static function listarProdutosPorCategoria(): array {
        $produtos = CatalogoDAL::getProdutos();
        $agrupados = [];
        foreach ($produtos as $p) {
            $cat = $p['categoria'] ?? 'Outros';
            $agrupados[$cat][] = $p;
        }
        return $agrupados;
    }

    private const CATEGORIAS_COMPLEMENTARES = [
        'Fogões'         => ['Exaustores'],
        'Fornos'         => ['Placas Vitro', 'Placas Indução'],
        'Placas Vitro'   => ['Exaustores'],
        'Placas Indução' => ['Exaustores'],
        'Placas Gás'     => ['Exaustores'],
        'Exaustores'     => ['Fogões', 'Fornos'],
    ];

    public static function listarRecomendacoesComplementares(array $categoriasPossuidas, array $produtoIdsPossuidos = [], int $limite = 2): array {
        $categoriasAlvo = [];
        foreach ($categoriasPossuidas as $categoria) {
            foreach (self::CATEGORIAS_COMPLEMENTARES[$categoria] ?? [] as $complementar) {
                if (!in_array($complementar, $categoriasPossuidas, true)) {
                    $categoriasAlvo[$complementar] = true;
                }
            }
        }

        $recomendacoes = [];
        foreach (array_keys($categoriasAlvo) as $categoria) {
            foreach (CatalogoDAL::getProdutos($categoria) as $produto) {
                if (!in_array((int) $produto['id'], $produtoIdsPossuidos, true)) {
                    $recomendacoes[] = $produto;
                    break;
                }
            }
            if (count($recomendacoes) >= $limite) {
                break;
            }
        }
        return array_slice($recomendacoes, 0, $limite);
    }


    public static function listarPecas(?string $tipo = null): array {
        $tipo = $tipo ? trim($tipo) : null;
        return CatalogoDAL::getPecas($tipo ?: null);
    }

    public static function listarPecasPorProduto(int $produtoId): array {
        $pecas = CatalogoDAL::getPecasPorProduto($produtoId);
        return self::agruparPecasPorTipo($pecas);
    }

    public static function obterDetalheProduto(int $produtoId): array {
        $produto = CatalogoDAL::getProdutoById($produtoId);

        if (!$produto) {
            return ['produto' => null, 'pecas' => ['peca' => [], 'acessorio' => []]];
        }

        $pecas = CatalogoDAL::getPecasPorProduto($produtoId);

        return [
            'produto' => $produto,
            'pecas'   => self::agruparPecasPorTipo($pecas),
        ];
    }

    public static function procurarPorNumeroDeSerie(string $numeroDeSerie): array {
        $numeroDeSerie = strtoupper(trim($numeroDeSerie));

        if (empty($numeroDeSerie)) {
            return ['produto' => null, 'pecas' => [], 'erro' => 'Número de série vazio.'];
        }

        $produto = CatalogoDAL::getProdutoPorNumeroDeSerie($numeroDeSerie);

        if (!$produto) {
            return ['produto' => null, 'pecas' => [], 'erro' => 'Número de série não encontrado.'];
        }

        $pecas = CatalogoDAL::getPecasPorNumeroDeSerie($numeroDeSerie);

        return [
            'produto' => $produto,
            'pecas'   => self::agruparPecasPorTipo($pecas),
            'erro'    => null,
        ];
    }

    public static function obterDetalhePeca(int $pecaId): array {
        $peca = CatalogoDAL::getPecaById($pecaId);

        if (!$peca) {
            return ['peca' => null, 'produtos' => [], 'alternativas' => []];
        }

        return [
            'peca'         => $peca,
            'produtos'     => CatalogoDAL::getProdutosPorPeca($pecaId),
            'alternativas' => CatalogoDAL::getPecasAlternativas($pecaId),
        ];
    }


    public static function listarConsumiveis(?string $tipo = null): array {
        $tipo = $tipo ? trim($tipo) : null;
        return CatalogoDAL::getConsumiveis($tipo ?: null);
    }

    public static function listarTiposConsumiveis(): array {
        return CatalogoDAL::getTiposConsumiveis();
    }

    public static function obterDetalheConsumivel(int $consumivelId): array {
        return ['consumivel' => CatalogoDAL::getConsumivelById($consumivelId)];
    }


    private static function agruparPecasPorTipo(array $pecas): array {
        $agrupadas = ['peca' => [], 'acessorio' => []];
        foreach ($pecas as $p) {
            $tipo = $p['tipo'] ?? 'peca';
            $agrupadas[$tipo][] = $p;
        }
        return $agrupadas;
    }

    public static function formatarPreco(float $preco): string {
        return number_format($preco, 2, ',', '.') . ' €';
    }


    private const CLASSE_MULTIPLICADOR = [
        'A+++' => 0.75, 'A++' => 0.85, 'A+' => 1.00, 'A' => 1.15,
        'B' => 1.40, 'C' => 1.70, 'D' => 2.05, 'E' => 2.45, 'F' => 2.90, 'G' => 3.40,
    ];

    private const CONSUMO_BASE_CATEGORIA = [
        'Fogões' => 500, 'Fornos' => 200, 'Placas Indução' => 300,
        'Placas Vitro' => 300, 'Placas Gás' => 260, 'Exaustores' => 150,
    ];

    private const PRECO_KWH = 0.22;

    public static function estimarConsumoAnual(array $produto): float {
        $base = self::CONSUMO_BASE_CATEGORIA[$produto['categoria'] ?? ''] ?? 300;
        $classe = strtoupper(trim($produto['eficiencia_energetica'] ?? 'A'));
        $multiplicador = self::CLASSE_MULTIPLICADOR[$classe] ?? self::CLASSE_MULTIPLICADOR['A'];
        return $base * $multiplicador;
    }

    public static function listarAlternativasMaisEficientes(array $produtosCasa, int $limite = 6): array {
        $sugestoes = [];

        foreach ($produtosCasa as $atual) {
            $consumoAtual = self::estimarConsumoAnual($atual);
            $categoria = $atual['categoria'] ?? null;
            if (!$categoria) {
                continue;
            }

            $melhor = null;
            $melhorConsumo = $consumoAtual;
            foreach (CatalogoDAL::getProdutos($categoria) as $candidato) {
                if ((int) $candidato['id'] === (int) ($atual['produto_id'] ?? $atual['id'] ?? 0)) {
                    continue;
                }
                $consumoCandidato = self::estimarConsumoAnual($candidato);
                if ($consumoCandidato < $melhorConsumo) {
                    $melhorConsumo = $consumoCandidato;
                    $melhor = $candidato;
                }
            }

            if ($melhor !== null) {
                $poupancaKwh = $consumoAtual - $melhorConsumo;
                $sugestoes[] = [
                    'atual'               => $atual,
                    'consumo_atual'       => $consumoAtual,
                    'alternativa'         => $melhor,
                    'consumo_alternativa' => $melhorConsumo,
                    'poupanca_kwh'        => $poupancaKwh,
                    'poupanca_eur'        => $poupancaKwh * self::PRECO_KWH,
                ];
            }
        }

        usort($sugestoes, fn($a, $b) => $b['poupanca_eur'] <=> $a['poupanca_eur']);

        return array_slice($sugestoes, 0, $limite);
    }

    public static function compararEficienciaEnergetica(array $produtoA, array $produtoB): array {
        $consumoA = self::estimarConsumoAnual($produtoA);
        $consumoB = self::estimarConsumoAnual($produtoB);

        $maior = max($consumoA, $consumoB);
        $menor = min($consumoA, $consumoB);
        $poupancaKwh = $maior - $menor;

        if (abs($consumoA - $consumoB) > 0.01) {
            $maisEficiente = $consumoA < $consumoB ? 'a' : 'b';
        } else {
            $precoA = (float) ($produtoA['preco_unitario'] ?? 0);
            $precoB = (float) ($produtoB['preco_unitario'] ?? 0);
            $maisEficiente = abs($precoA - $precoB) > 0.01 ? ($precoA < $precoB ? 'a' : 'b') : null;
        }

        return [
            'consumo_a'      => round($consumoA),
            'consumo_b'      => round($consumoB),
            'mais_eficiente' => $maisEficiente,
            'poupanca_kwh'   => round($poupancaKwh),
            'poupanca_eur'   => round($poupancaKwh * self::PRECO_KWH),
            'poupanca_pct'   => $maior > 0 ? round(($poupancaKwh / $maior) * 100, 1) : 0.0,
        ];
    }
}