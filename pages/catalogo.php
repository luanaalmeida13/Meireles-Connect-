<?php
require_once '../includes/session.php';
require_once '../includes/bll/catalogoBLL.php';
require_once '../includes/dal/stockDAL.php';

$tabAtiva        = $_GET['tab']       ?? 'produtos';
$categoriaFiltro = $_GET['categoria'] ?? '';
$tipoFiltro      = $_GET['tipo']      ?? '';
$serialInput     = trim($_GET['serie'] ?? '');
$pesquisaInput   = trim($_GET['q']     ?? '');

$categorias  = CatalogoBLL::listarCategorias();
$tiposConsum = CatalogoBLL::listarTiposConsumiveis();

$produtos = $pecas = $consumiveis = [];
$resultadoSerie = null;

if ($tabAtiva === 'produtos') {
    $produtos = CatalogoBLL::listarProdutos($categoriaFiltro ?: null);

} elseif ($tabAtiva === 'pecas') {
    if ($serialInput !== '') {
        $resultadoSerie = CatalogoBLL::procurarPorNumeroDeSerie($serialInput);
    } else {
        $pecas = CatalogoBLL::listarPecas($tipoFiltro ?: null);
    }

} elseif ($tabAtiva === 'consumiveis') {
    $consumiveis = CatalogoBLL::listarConsumiveis($tipoFiltro ?: null);
}

if ($pesquisaInput !== '') {
    $filtrarPorNome = fn (array $itens) => array_values(array_filter(
        $itens,
        fn ($item) => stripos($item['nome'] ?? '', $pesquisaInput) !== false
    ));
    $produtos    = $filtrarPorNome($produtos);
    $pecas       = $filtrarPorNome($pecas);
    $consumiveis = $filtrarPorNome($consumiveis);
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catálogo — Meireles Connect</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../CSS/catalogo.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap catalogo-page">

  <!-- TÍTULO ------------------------------------------------------------------>
  <div class="cat-header">
    <h1>Catálogo Meireles</h1>
    <p>Produtos, peças de substituição e consumíveis originais.</p>
  </div>

  <!-- TABS -------------------------------------------------------------------->
  <nav class="cat-tabs" aria-label="Secções do catálogo">
    <a href="?tab=produtos"
       class="cat-tab <?= $tabAtiva === 'produtos'    ? 'active' : '' ?>">Produtos</a>
    <a href="?tab=pecas"
       class="cat-tab <?= $tabAtiva === 'pecas'       ? 'active' : '' ?>">Peças &amp; Acessórios</a>
    <a href="?tab=consumiveis"
       class="cat-tab <?= $tabAtiva === 'consumiveis' ? 'active' : '' ?>">Consumíveis</a>
  </nav>

  <!-- PESQUISA POR NOME (produtos, modelos, peças...) --------------------------->
  <form method="get" class="cat-searchbar">
    <input type="hidden" name="tab" value="<?= htmlspecialchars($tabAtiva) ?>">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="search" name="q" value="<?= htmlspecialchars($pesquisaInput) ?>" placeholder="Pesquisar produtos, modelos, peças..." aria-label="Pesquisar">
    <button type="submit" class="btn-primary-inline">Pesquisar</button>
  </form>

  <!-- ══════════════════════════════════════════════════════════════════════════
       TAB: PRODUTOS
  ══════════════════════════════════════════════════════════════════════════════ -->
  <?php if ($tabAtiva === 'produtos'): ?>

  <!-- PROCURA POR NÚMERO DE SÉRIE -->
  <div class="serie-box" style="margin-bottom:32px">
    <h2>Procurar produto pelo nº de série</h2>
    <p>Insere o número de série para encontrar o teu equipamento.</p>
    <form method="get" class="serie-form">
      <input type="hidden" name="tab" value="produtos">
      <input type="text" name="serie"
             value="<?= htmlspecialchars($serialInput) ?>"
             placeholder="Ex: MR2024E612BL-00821"
             aria-label="Número de série">
      <button type="submit" class="btn-primary-inline">Procurar</button>
    </form>
    <small>O nº de série encontra-se na etiqueta na traseira ou lateral do equipamento.</small>
  </div>

  <?php if ($serialInput !== '' && $tabAtiva === 'produtos'):
    $res = CatalogoBLL::procurarPorNumeroDeSerie($serialInput);
    if ($res['erro']): ?>
      <div class="cat-alerta"><?= htmlspecialchars($res['erro']) ?></div>
    <?php elseif ($res['produto']): $p = $res['produto']; ?>
  <div class="serie-resultado" style="margin-bottom:32px">
    <p class="serie-produto-label">Resultado para o nº de série <strong><?= htmlspecialchars($serialInput) ?></strong></p>
    <div class="prod-grid">
      <a class="prod-card" href="produto.php?id=<?= (int)$p['id'] ?>">
        <div class="prod-img">
          <?php if (!empty($p['foto'])): ?>
            <img src="<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
          <?php else: ?>
            <span class="prod-no-img">Sem imagem</span>
          <?php endif; ?>
        </div>
        <div class="prod-body">
          <span class="prod-categoria"><?= htmlspecialchars($p['categoria'] ?? '') ?></span>
          <h3 class="prod-nome"><?= htmlspecialchars($p['nome']) ?></h3>
          <p class="prod-modelo"><?= htmlspecialchars($p['modelo'] ?? '') ?></p>
          <p class="prod-desc"><?= htmlspecialchars($p['descricao'] ?? '') ?></p>
          <div class="prod-footer">
            <span class="prod-preco"><?= CatalogoBLL::formatarPreco((float)$p['preco_unitario']) ?></span>
            <?php if (!empty($p['eficiencia_energetica'])): ?>
              <?php $cls = strtolower(str_replace(['+++','++','+'], ['ppp','pp','p'], $p['eficiencia_energetica'])); ?>
              <span class="prod-eficiencia ef-<?= $cls ?>"><?= htmlspecialchars($p['eficiencia_energetica']) ?></span>
            <?php endif; ?>
          </div>
        </div>
      </a>
    </div>
  </div>
<?php endif; ?>
  <?php endif; ?>

  <form method="get" class="cat-filtros">
    <input type="hidden" name="tab" value="produtos">
    <label for="categoria">Categoria:</label>
    <select name="categoria" id="categoria" onchange="this.form.submit()">
      <option value="">Todas</option>
      <?php foreach ($categorias as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>"
          <?= $categoriaFiltro === $cat ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <a href="comparar_produtos.php" class="btn-primary-inline" style="margin-left:auto">
      Comparar poupança energética entre produtos
    </a>
  </form>

  <?php if (empty($produtos)): ?>
    <p class="cat-empty">Nenhum produto encontrado.</p>
  <?php else: ?>
    <div class="prod-grid">
      <?php foreach ($produtos as $p): ?>
        <?php $semStockCard = stockDAL_totalStockProduto((int) $p['id']) <= 0; ?>
        <a class="prod-card" href="produto.php?id=<?= (int)$p['id'] ?>">
          <div class="prod-img<?= $semStockCard ? ' prod-img-semstock' : '' ?>">
            <?php if (!empty($p['foto'])): ?>
              <img src="<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            <?php else: ?>
              <span class="prod-no-img">Sem imagem</span>
            <?php endif; ?>
            <?php if ($semStockCard): ?>
              <span class="badge badge-off prod-img-badge">Sem stock</span>
            <?php endif; ?>
          </div>
          <div class="prod-body">
            <span class="prod-categoria"><?= htmlspecialchars($p['categoria'] ?? '') ?></span>
            <h3 class="prod-nome"><?= htmlspecialchars($p['nome']) ?></h3>
            <p class="prod-modelo"><?= htmlspecialchars($p['modelo'] ?? '') ?></p>
            <p class="prod-desc"><?= htmlspecialchars($p['descricao'] ?? '') ?></p>
            <div class="prod-footer">
              <span class="prod-preco"><?= CatalogoBLL::formatarPreco((float)$p['preco_unitario']) ?></span>
              <?php if (!empty($p['eficiencia_energetica'])): ?>
                <?php $cls = strtolower(str_replace(['+++', '++', '+'], ['ppp', 'pp', 'p'], $p['eficiencia_energetica'])); ?>
                <span class="prod-eficiencia ef-<?= $cls ?>">
                  <?= htmlspecialchars($p['eficiencia_energetica']) ?>
                </span>
              <?php endif; ?>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>


  <!-- ══════════════════════════════════════════════════════════════════════════
       TAB: PEÇAS
  ══════════════════════════════════════════════════════════════════════════════ -->
  <?php elseif ($tabAtiva === 'pecas'): ?>

  <!-- PROCURA POR NÚMERO DE SÉRIE -->
  <div class="serie-box">
    <h2>Procurar pelo nº de série</h2>
    <p>Insere o número de série do teu equipamento para ver as peças compatíveis.</p>
    <form method="get" class="serie-form">
      <input type="hidden" name="tab" value="pecas">
      <input type="text" name="serie" id="serie"
             value="<?= htmlspecialchars($serialInput) ?>"
             placeholder="Ex: MR2024E612BL-00821"
             aria-label="Número de série">
      <button type="submit" class="btn-primary-inline">Procurar</button>
    </form>
    <small>O nº de série encontra-se na etiqueta na traseira ou lateral do equipamento.</small>
  </div>

  <!-- RESULTADO DE SÉRIE -->
  <?php if ($resultadoSerie !== null): ?>
    <?php if ($resultadoSerie['erro']): ?>
      <div class="cat-alerta"><?= htmlspecialchars($resultadoSerie['erro']) ?></div>
    <?php else: ?>
      <?php $prod = $resultadoSerie['produto']; ?>
      <div class="serie-resultado">
        <p class="serie-produto-label">
          Peças compatíveis com: <strong><?= htmlspecialchars($prod['nome']) ?></strong>
          (Modelo <?= htmlspecialchars($prod['modelo'] ?? '') ?>)
        </p>

        <?php foreach (['peca' => 'Peças de substituição', 'acessorio' => 'Acessórios'] as $tipo => $label): ?>
          <?php $lista = $resultadoSerie['pecas'][$tipo] ?? []; ?>
          <?php if (!empty($lista)): ?>
            <h3><?= $label ?></h3>
            <div class="pecas-lista">
              <?php foreach ($lista as $p): ?>
                <a class="peca-row" href="peca.php?id=<?= (int)$p['id'] ?>">
                  <div class="peca-info">
                    <span class="peca-nome"><?= htmlspecialchars($p['nome']) ?></span>
                    <span class="peca-preco"><?= CatalogoBLL::formatarPreco((float)$p['preco']) ?></span>
                  </div>
                  <span class="badge-orig">Original</span>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if (empty($resultadoSerie['pecas']['peca']) && empty($resultadoSerie['pecas']['acessorio'])): ?>
          <p class="cat-empty">Não foram encontradas peças para este equipamento.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <!-- NAVEGAÇÃO POR TIPO (quando não há pesquisa de série) -->
  <?php if ($resultadoSerie === null): ?>

  <form method="get" class="cat-filtros">
    <input type="hidden" name="tab" value="pecas">
    <label for="tipo">Tipo:</label>
    <select name="tipo" id="tipo" onchange="this.form.submit()">
      <option value="">Todos</option>
      <option value="peca"      <?= $tipoFiltro === 'peca'      ? 'selected' : '' ?>>Peças de substituição</option>
      <option value="acessorio" <?= $tipoFiltro === 'acessorio' ? 'selected' : '' ?>>Acessórios</option>
    </select>
  </form>

  <?php if (empty($pecas)): ?>
    <p class="cat-empty">Nenhuma peça encontrada.</p>
  <?php else: ?>
    <div class="pecas-lista pecas-lista--grid">
      <?php foreach ($pecas as $p): ?>
        <a class="peca-card" href="peca.php?id=<?= (int)$p['id'] ?>">
          <div class="peca-card-img">
            <?php if (!empty($p['foto'])): ?>
              <img src="<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            <?php else: ?>
              <span class="prod-no-img">—</span>
            <?php endif; ?>
          </div>
          <div class="peca-card-body">
            <span class="prod-categoria"><?= $p['tipo'] === 'acessorio' ? 'Acessório' : 'Peça' ?></span>
            <h3 class="prod-nome"><?= htmlspecialchars($p['nome']) ?></h3>
            <p class="prod-preco"><?= CatalogoBLL::formatarPreco((float)$p['preco']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php endif; ?>


  <!-- ══════════════════════════════════════════════════════════════════════════
       TAB: CONSUMÍVEIS
  ══════════════════════════════════════════════════════════════════════════════ -->
  <?php elseif ($tabAtiva === 'consumiveis'): ?>

  <form method="get" class="cat-filtros">
    <input type="hidden" name="tab" value="consumiveis">
    <label for="tipo">Tipo:</label>
    <select name="tipo" id="tipo" onchange="this.form.submit()">
      <option value="">Todos</option>
      <?php foreach ($tiposConsum as $t): ?>
        <option value="<?= htmlspecialchars($t) ?>"
          <?= $tipoFiltro === $t ? 'selected' : '' ?>>
          <?= htmlspecialchars($t) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <?php if (empty($consumiveis)): ?>
    <p class="cat-empty">Nenhum consumível encontrado.</p>
  <?php else: ?>
    <div class="prod-grid">
      <?php foreach ($consumiveis as $c): ?>
        <a class="prod-card" href="consumivel.php?id=<?= (int)$c['id'] ?>">
          <div class="prod-img">
            <?php if (!empty($c['foto'])): ?>
              <img src="<?= htmlspecialchars($c['foto']) ?>" alt="<?= htmlspecialchars($c['nome']) ?>">
            <?php else: ?>
              <span class="prod-no-img">Sem imagem</span>
            <?php endif; ?>
          </div>
          <div class="prod-body">
            <span class="prod-categoria"><?= htmlspecialchars($c['tipo'] ?? '') ?></span>
            <h3 class="prod-nome"><?= htmlspecialchars($c['nome']) ?></h3>
            <p class="prod-desc"><?= htmlspecialchars($c['descricao'] ?? '') ?></p>
            <p class="prod-preco"><?= CatalogoBLL::formatarPreco((float)$c['preco']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php endif; ?>

</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>