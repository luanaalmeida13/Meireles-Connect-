<?php

require_once __DIR__ . '/../dal/carrinhoDAL.php';
require_once __DIR__ . '/../dal/catalogoDAL.php';
require_once __DIR__ . '/../dal/encomendaDAL.php';
require_once __DIR__ . '/../dal/stockDAL.php';
require_once __DIR__ . '/../dal/pagamentoDAL.php';
require_once __DIR__ . '/../dal/utilizadorDAL.php';
require_once __DIR__ . '/../geo.php';
require_once __DIR__ . '/../session.php';

const CARRINHO_TIPOS_VALIDOS = ['produto', 'peca', 'consumivel'];


function carrinhoBLL_sessaoGarantida(): void {
    if (!isset($_SESSION['carrinho_convidado']) || !is_array($_SESSION['carrinho_convidado'])) {
        $_SESSION['carrinho_convidado'] = ['produto' => [], 'peca' => [], 'consumivel' => []];
    }
}

function carrinhoBLL_ehConsumidor(): bool {
    return sessaoIniciada() && utilizadorTipo() === 'consumidor';
}

function carrinhoBLL_adicionarItem(string $tipo, int $itemId, int $quantidade = 1): array {
    if (!in_array($tipo, CARRINHO_TIPOS_VALIDOS, true) || $itemId <= 0) {
        return ['erros' => ['Item inválido.'], 'sucesso' => false];
    }
    $quantidade = max(1, $quantidade);

    $stockTotal = stockDAL_totalStock($tipo, $itemId);
    if ($stockTotal !== null) {
        $emCarrinho = carrinhoBLL_obterQuantidadeNoCarrinho($tipo, $itemId);
        if ($emCarrinho >= $stockTotal) {
            return ['erros' => ['Já tens no carrinho a quantidade máxima disponível em stock.'], 'sucesso' => false];
        }
        $quantidade = min($quantidade, $stockTotal - $emCarrinho);
    }

    if (carrinhoBLL_ehConsumidor()) {
        $carrinhoId = carrinhoDAL_obterOuCriarAtivo(utilizadorId());
        carrinhoDAL_adicionarItem($carrinhoId, $tipo, $itemId, $quantidade);
        carrinhoBLL_recalcularTotal($carrinhoId);
    } else {
        carrinhoBLL_sessaoGarantida();
        $atual = $_SESSION['carrinho_convidado'][$tipo][$itemId] ?? 0;
        $_SESSION['carrinho_convidado'][$tipo][$itemId] = $atual + $quantidade;
    }

    return ['erros' => [], 'sucesso' => true];
}

function carrinhoBLL_obterQuantidadeNoCarrinho(string $tipo, int $itemId): int {
    foreach (carrinhoBLL_obterItens() as $item) {
        if ($item['tipo'] === $tipo && $item['id'] === $itemId) {
            return $item['quantidade'];
        }
    }
    return 0;
}

function carrinhoBLL_atualizarQuantidade(string $tipo, int $itemId, int $quantidade): void {
    if (!in_array($tipo, CARRINHO_TIPOS_VALIDOS, true)) {
        return;
    }
    if ($quantidade <= 0) {
        carrinhoBLL_removerItem($tipo, $itemId);
        return;
    }

    $stockTotal = stockDAL_totalStock($tipo, $itemId);
    if ($stockTotal !== null) {
        $quantidade = min($quantidade, max(0, $stockTotal));
        if ($quantidade <= 0) {
            carrinhoBLL_removerItem($tipo, $itemId);
            return;
        }
    }

    if (carrinhoBLL_ehConsumidor()) {
        $carrinhoId = carrinhoDAL_obterOuCriarAtivo(utilizadorId());
        carrinhoDAL_definirQuantidade($carrinhoId, $tipo, $itemId, $quantidade);
        carrinhoBLL_recalcularTotal($carrinhoId);
    } else {
        carrinhoBLL_sessaoGarantida();
        if (isset($_SESSION['carrinho_convidado'][$tipo][$itemId])) {
            $_SESSION['carrinho_convidado'][$tipo][$itemId] = $quantidade;
        }
    }
}

function carrinhoBLL_removerItem(string $tipo, int $itemId): void {
    if (!in_array($tipo, CARRINHO_TIPOS_VALIDOS, true)) {
        return;
    }
    if (carrinhoBLL_ehConsumidor()) {
        $carrinhoId = carrinhoDAL_obterOuCriarAtivo(utilizadorId());
        carrinhoDAL_removerItem($carrinhoId, $tipo, $itemId);
        carrinhoBLL_recalcularTotal($carrinhoId);
    } else {
        carrinhoBLL_sessaoGarantida();
        unset($_SESSION['carrinho_convidado'][$tipo][$itemId]);
    }
}

function carrinhoBLL_obterItens(): array {
    if (carrinhoBLL_ehConsumidor()) {
        $carrinhoId = carrinhoDAL_obterOuCriarAtivo(utilizadorId());
        $itens = [];
        foreach (carrinhoDAL_listarProdutos($carrinhoId) as $p) {
            $itens[] = carrinhoBLL_formatarItem('produto', $p);
        }
        foreach (carrinhoDAL_listarPecas($carrinhoId) as $p) {
            $itens[] = carrinhoBLL_formatarItem('peca', $p);
        }
        foreach (carrinhoDAL_listarConsumiveis($carrinhoId) as $p) {
            $itens[] = carrinhoBLL_formatarItem('consumivel', $p);
        }
        return $itens;
    }

    carrinhoBLL_sessaoGarantida();
    $itens = [];
    foreach ($_SESSION['carrinho_convidado']['produto'] ?? [] as $id => $qtd) {
        $p = CatalogoDAL::getProdutoById((int) $id);
        if ($p) {
            $itens[] = carrinhoBLL_formatarItem('produto', ['id' => $p['id'], 'nome' => $p['nome'], 'foto' => $p['foto'], 'preco' => $p['preco_unitario'], 'quantidade' => $qtd]);
        }
    }
    foreach ($_SESSION['carrinho_convidado']['peca'] ?? [] as $id => $qtd) {
        $p = CatalogoDAL::getPecaById((int) $id);
        if ($p) {
            $itens[] = carrinhoBLL_formatarItem('peca', ['id' => $p['id'], 'nome' => $p['nome'], 'foto' => $p['foto'], 'preco' => $p['preco'], 'quantidade' => $qtd]);
        }
    }
    foreach ($_SESSION['carrinho_convidado']['consumivel'] ?? [] as $id => $qtd) {
        $p = CatalogoDAL::getConsumivelById((int) $id);
        if ($p) {
            $itens[] = carrinhoBLL_formatarItem('consumivel', ['id' => $p['id'], 'nome' => $p['nome'], 'foto' => $p['foto'], 'preco' => $p['preco'], 'quantidade' => $qtd]);
        }
    }
    return $itens;
}

function carrinhoBLL_formatarItem(string $tipo, array $linha): array {
    $preco = (float) $linha['preco'];
    $qtd   = (int) $linha['quantidade'];
    return [
        'tipo'       => $tipo,
        'id'         => (int) $linha['id'],
        'nome'       => $linha['nome'],
        'foto'       => $linha['foto'],
        'preco'      => $preco,
        'quantidade' => $qtd,
        'subtotal'   => $preco * $qtd,
    ];
}

function carrinhoBLL_calcularTotal(array $itens): float {
    $total = 0.0;
    foreach ($itens as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

function carrinhoBLL_contarItens(): int {
    $total = 0;
    foreach (carrinhoBLL_obterItens() as $item) {
        $total += $item['quantidade'];
    }
    return $total;
}

function carrinhoBLL_recalcularTotal(int $carrinhoId): void {
    $itens = [];
    foreach (carrinhoDAL_listarProdutos($carrinhoId) as $p)    { $itens[] = carrinhoBLL_formatarItem('produto', $p); }
    foreach (carrinhoDAL_listarPecas($carrinhoId) as $p)       { $itens[] = carrinhoBLL_formatarItem('peca', $p); }
    foreach (carrinhoDAL_listarConsumiveis($carrinhoId) as $p) { $itens[] = carrinhoBLL_formatarItem('consumivel', $p); }
    carrinhoDAL_atualizarTotal($carrinhoId, carrinhoBLL_calcularTotal($itens));
}

function carrinhoBLL_fundirConvidadoNoLogin(int $consumidorId): void {
    if (empty($_SESSION['carrinho_convidado'])) {
        return;
    }
    $carrinhoId = carrinhoDAL_obterOuCriarAtivo($consumidorId);
    foreach (CARRINHO_TIPOS_VALIDOS as $tipo) {
        foreach ($_SESSION['carrinho_convidado'][$tipo] ?? [] as $itemId => $quantidade) {
            if ($quantidade > 0) {
                carrinhoDAL_adicionarItem($carrinhoId, $tipo, (int) $itemId, (int) $quantidade);
            }
        }
    }
    carrinhoBLL_recalcularTotal($carrinhoId);
    unset($_SESSION['carrinho_convidado']);
}


function carrinhoBLL_escolherLojaMaisProxima(array $lojasComStock, ?string $moradaCliente): ?array {
    if (empty($lojasComStock)) {
        return null;
    }

    $coordCliente = $moradaCliente ? geo_coordenadasDaMorada($moradaCliente) : null;
    if ($coordCliente === null) {
        return $lojasComStock[0];
    }

    $melhor = null;
    $melhorDistancia = INF;
    foreach ($lojasComStock as $loja) {
        $coordLoja = geo_coordenadasDaMorada($loja['localizacao'] ?? '');
        if ($coordLoja === null) {
            continue;
        }
        $distancia = geo_distanciaKm($coordCliente[0], $coordCliente[1], $coordLoja[0], $coordLoja[1]);
        if ($distancia < $melhorDistancia) {
            $melhorDistancia = $distancia;
            $melhor = $loja;
        }
    }
    return $melhor ?? $lojasComStock[0];
}

function carrinhoBLL_finalizarEncomenda(int $consumidorId, int $metodoId, ?string $moradaCliente): array {
    $itens = carrinhoBLL_obterItens();
    if (empty($itens)) {
        return ['erros' => ['O carrinho está vazio.'], 'sucesso' => false, 'encomenda_id' => null];
    }
    if (pagamentoDAL_obterMetodo($metodoId) === null) {
        return ['erros' => ['Método de pagamento inválido.'], 'sucesso' => false, 'encomenda_id' => null];
    }

    $pdo = Database::getConnection();
    $pdo->beginTransaction();

    try {
        $lojaEscolhidaId = null;
        $contagemLojas    = [];
        $linhasParaInserir = [];

        foreach ($itens as $item) {
            if ($item['tipo'] === 'consumivel') {
                $linhasParaInserir[] = $item + ['loja_id' => null];
                continue;
            }

            $lojasComStock = $item['tipo'] === 'produto'
                ? stockDAL_lojasComStockProduto($item['id'])
                : stockDAL_lojasComStockPeca($item['id']);

            $lojasComStockSuficiente = array_values(array_filter(
                $lojasComStock,
                fn($l) => (int) $l['quantidade_disponivel'] >= $item['quantidade']
            ));

            $lojaEscolhida = carrinhoBLL_escolherLojaMaisProxima($lojasComStockSuficiente, $moradaCliente);
            if ($lojaEscolhida === null) {
                throw new RuntimeException("Sem stock suficiente de \"{$item['nome']}\" em nenhuma loja.");
            }

            $lojaId = (int) $lojaEscolhida['loja_id'];

            $ok = $item['tipo'] === 'produto'
                ? stockDAL_removerStockProduto($lojaId, $item['id'], $item['quantidade'])
                : stockDAL_removerStockPeca($lojaId, $item['id'], $item['quantidade']);

            if (!$ok) {
                throw new RuntimeException("Não foi possível reservar stock de \"{$item['nome']}\".");
            }

            $contagemLojas[$lojaId] = ($contagemLojas[$lojaId] ?? 0) + $item['quantidade'];
            $linhasParaInserir[] = $item + ['loja_id' => $lojaId];
        }

        if (!empty($contagemLojas)) {
            arsort($contagemLojas);
            $lojaEscolhidaId = array_key_first($contagemLojas);
        }

        $valorTotal   = carrinhoBLL_calcularTotal($itens);
        $encomendaId  = encomendaDAL_criar($consumidorId, $lojaEscolhidaId, $metodoId, $valorTotal);

        foreach ($linhasParaInserir as $linha) {
            match ($linha['tipo']) {
                'produto'    => encomendaDAL_inserirProduto($encomendaId, $linha['id'], $linha['quantidade'], $linha['preco']),
                'peca'       => encomendaDAL_inserirPeca($encomendaId, $linha['id'], $linha['quantidade'], $linha['preco']),
                'consumivel' => encomendaDAL_inserirConsumivel($encomendaId, $linha['id'], $linha['quantidade'], $linha['preco']),
            };
        }

        pagamentoDAL_registar($encomendaId, $metodoId, $valorTotal, 'pago');

        if (carrinhoBLL_ehConsumidor()) {
            $carrinhoId = carrinhoDAL_obterOuCriarAtivo($consumidorId);
            carrinhoDAL_marcarConvertido($carrinhoId);
        }

        $pdo->commit();

        unset($_SESSION['carrinho_convidado']);

        return ['erros' => [], 'sucesso' => true, 'encomenda_id' => $encomendaId];
    } catch (Throwable $e) {
        $pdo->rollBack();
        return ['erros' => [$e->getMessage()], 'sucesso' => false, 'encomenda_id' => null];
    }
}
?>
