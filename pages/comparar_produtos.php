<?php
require_once '../includes/session.php';
require_once '../includes/bll/catalogoBLL.php';

$produtosPorCategoria = CatalogoBLL::listarProdutosPorCategoria();

$produto1Id = (int) ($_GET['produto1'] ?? 0);
$produto2Id = (int) ($_GET['produto2'] ?? 0);
$mesmoProduto = $produto1Id > 0 && $produto1Id === $produto2Id;

$produtoA = $produto1Id > 0 ? CatalogoDAL::getProdutoById($produto1Id) : null;
$produtoB = ($produto2Id > 0 && !$mesmoProduto) ? CatalogoDAL::getProdutoById($produto2Id) : null;

$comparacao = ($produtoA && $produtoB) ? CatalogoBLL::compararEficienciaEnergetica($produtoA, $produtoB) : null;

function efClasse(string $classe): string {
    return strtolower(str_replace(['+++', '++', '+'], ['ppp', 'pp', 'p'], $classe));
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Comparar produtos — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/catalogo.css">
<link rel="stylesheet" href="../CSS/compararProdutos.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap cmp-page">

  <nav class="breadcrumb" aria-label="Navegação estrutural">
    <a href="catalogo.php">Catálogo</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-atual">Comparar produtos</span>
  </nav>

  <div class="section-header cmp-header">
    <div class="section-kicker">Poupança energética</div>
    <h1>Compara dois produtos e vê a poupança estimada</h1>
    <p>Escolhe qualquer produto Meireles e compara as classes energéticas para saberes quanto podes poupar por ano.</p>
  </div>

  <form method="get" class="cmp-picker-form">
    <div class="cmp-picker">
      <label for="produto1">1º produto</label>
      <select name="produto1" id="produto1">
        <option value="">— Escolher produto —</option>
        <?php foreach ($produtosPorCategoria as $categoria => $lista): ?>
          <optgroup label="<?= htmlspecialchars($categoria) ?>">
            <?php foreach ($lista as $p): ?>
              <option value="<?= (int) $p['id'] ?>" <?= $produto1Id === (int) $p['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nome']) ?> <?= !empty($p['eficiencia_energetica']) ? '(' . htmlspecialchars($p['eficiencia_energetica']) . ')' : '' ?>
              </option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="cmp-vs" aria-hidden="true">VS</div>

    <div class="cmp-picker">
      <label for="produto2">2º produto</label>
      <select name="produto2" id="produto2">
        <option value="">— Escolher produto —</option>
        <?php foreach ($produtosPorCategoria as $categoria => $lista): ?>
          <optgroup label="<?= htmlspecialchars($categoria) ?>">
            <?php foreach ($lista as $p): ?>
              <option value="<?= (int) $p['id'] ?>" <?= $produto2Id === (int) $p['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nome']) ?> <?= !empty($p['eficiencia_energetica']) ? '(' . htmlspecialchars($p['eficiencia_energetica']) . ')' : '' ?>
              </option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
      </select>
    </div>

    <button type="submit" class="btn btn-primary cmp-btn-comparar">Comparar</button>
  </form>

  <?php if ($mesmoProduto): ?>
    <div class="cat-alerta">Escolhe dois produtos diferentes para comparar.</div>
  <?php endif; ?>
  <?php if ($produto1Id > 0 && !$produtoA): ?>
    <div class="cat-alerta">O 1º produto selecionado já não está disponível.</div>
  <?php endif; ?>
  <?php if ($produto2Id > 0 && !$mesmoProduto && !$produtoB): ?>
    <div class="cat-alerta">O 2º produto selecionado já não está disponível.</div>
  <?php endif; ?>

  <?php if ($comparacao): ?>
    <div class="sim-wrap cmp-resultado">

      <div class="sim-left">
        <div class="cmp-produtos-lado-a-lado">
          <?php foreach ([['a', $produtoA], ['b', $produtoB]] as [$lado, $p]): ?>
            <a href="produto.php?id=<?= (int) $p['id'] ?>" class="cmp-produto-mini <?= $comparacao['mais_eficiente'] === $lado ? 'is-vencedor' : '' ?>">
              <div class="cmp-produto-mini-img">
                <?php if (!empty($p['foto'])): ?>
                  <img src="<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
                <?php else: ?>
                  <span class="prod-no-img">—</span>
                <?php endif; ?>
              </div>
              <span class="prod-categoria"><?= htmlspecialchars($p['categoria'] ?? '') ?></span>
              <h3 class="cmp-produto-mini-nome"><?= htmlspecialchars($p['nome']) ?></h3>
              <?php if (!empty($p['eficiencia_energetica'])): ?>
                <span class="prod-eficiencia ef-<?= efClasse($p['eficiencia_energetica']) ?>"><?= htmlspecialchars($p['eficiencia_energetica']) ?></span>
              <?php endif; ?>
              <span class="cmp-produto-mini-preco"><?= CatalogoBLL::formatarPreco((float) $p['preco_unitario']) ?></span>
              <?php if ($comparacao['mais_eficiente'] === $lado): ?>
                <span class="cmp-badge-vencedor"><?= $comparacao['poupanca_eur'] > 0 ? 'Mais eficiente' : 'Mais barato' ?></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="sim-right">
        <div class="sim-result-card" aria-live="polite">
          <div class="sim-result-label">Poupança estimada</div>
          <div class="sim-result-value"><?= $comparacao['poupanca_eur'] > 0 ? $comparacao['poupanca_eur'] . ' €' : 'Insignificante' ?></div>
          <div class="sim-result-unit">por ano, ao escolher o produto mais eficiente</div>
          <div class="sim-bar-label">
            <span><?= htmlspecialchars($produtoA['nome']) ?></span>
            <span><?= htmlspecialchars($produtoB['nome']) ?></span>
          </div>
          <?php $maxConsumo = max($comparacao['consumo_a'], $comparacao['consumo_b'], 1); ?>
          <div class="sim-bar-track">
            <div class="sim-bar-old" style="width:<?= round($comparacao['consumo_a'] / $maxConsumo * 100, 1) ?>%"></div>
          </div>
          <div class="sim-bar-track sim-bar-track-new">
            <div class="sim-bar-new" style="width:<?= round($comparacao['consumo_b'] / $maxConsumo * 100, 1) ?>%"></div>
          </div>
          <div class="sim-note">
            <?php if ($comparacao['poupanca_kwh'] > 0): ?>
              Consumo estimado: <?= $comparacao['consumo_a'] ?> kWh/ano vs <?= $comparacao['consumo_b'] ?> kWh/ano.
              A diferença é de cerca de <?= $comparacao['poupanca_kwh'] ?> kWh/ano (<?= $comparacao['poupanca_pct'] ?>%),
              equivalente a <?= $comparacao['poupanca_eur'] ?> € ao preço médio de 22 cênt/kWh.
            <?php else: ?>
              Os dois produtos têm um consumo estimado muito semelhante.
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div>
  <?php elseif (($produtoA || $produtoB) && !$mesmoProduto): ?>
    <div class="cmp-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
      <h2>Escolhe os dois produtos</h2>
      <p>Seleciona um 1º e um 2º produto para veres a comparação de eficiência energética.</p>
    </div>
  <?php endif; ?>

</main>

<?php include '../includes/footer.php'; ?>

<script>
  let toastTimer;
  function toast(msg) {
    const t = document.getElementById('toast');
    const m = document.getElementById('toastMsg');
    if (!t || !m) return;
    m.textContent = msg;
    t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => t.classList.remove('show'), 2800);
  }
  document.querySelector('.cmp-picker-form').addEventListener('submit', (e) => {
    const p1 = document.getElementById('produto1').value;
    const p2 = document.getElementById('produto2').value;
    if (p1 && p2 && p1 === p2) {
      e.preventDefault();
      toast('Escolhe dois produtos diferentes para comparar.');
    }
  });
</script>

</body>
</html>
