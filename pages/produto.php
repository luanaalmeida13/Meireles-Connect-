<?php
require_once '../includes/session.php';
require_once '../includes/bll/catalogoBLL.php';
require_once '../includes/bll/favoritoBLL.php';
require_once '../includes/dal/stockDAL.php';
require_once '../includes/dal/conteudoApoioDAL.php';

$produtoId = (int)($_GET['id'] ?? 0);

if ($produtoId <= 0) {
    header('Location: catalogo.php?tab=produtos');
    exit;
}

$detalhe = CatalogoBLL::obterDetalheProduto($produtoId);
$produto = $detalhe['produto'];
$ehFavorito = $produto ? favoritoBLL_estaNosFavoritos('produto', $produtoId) : false;

if (!$produto) {
    http_response_code(404);
} else {
    CatalogoDAL::registarCliqueProduto($produtoId, sessaoIniciada() ? utilizadorId() : null);
}

$pecas      = $detalhe['pecas']['peca']      ?? [];
$acessorios = $detalhe['pecas']['acessorio'] ?? [];
$totalCompativeis = count($pecas) + count($acessorios);
$conteudosApoio = $produto ? conteudoApoioDAL_listarPorProduto($produtoId) : [];

if ($produto) {
    $efClasse = strtolower(str_replace(['+++', '++', '+'], ['ppp', 'pp', 'p'], $produto['eficiencia_energetica'] ?? ''));
    $stockTotal = stockDAL_totalStockProduto($produtoId);
    $semStock = $stockTotal <= 0;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $produto ? htmlspecialchars($produto['nome']) . ' — Meireles Connect' : 'Produto não encontrado — Meireles Connect' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../CSS/produto.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap produto-page">

  <?php if (!$produto): ?>

    <div class="prod-naoencontrado">
      <h1>Produto não encontrado</h1>
      <p>O produto que procuras pode ter sido descontinuado ou o endereço está incorreto.</p>
      <a href="catalogo.php?tab=produtos" class="btn btn-primary">Voltar ao catálogo</a>
    </div>

  <?php else: ?>

    <!-- BREADCRUMB --------------------------------------------------------->
    <nav class="breadcrumb" aria-label="Navegação estrutural">
      <a href="catalogo.php?tab=produtos">Catálogo</a>
      <span aria-hidden="true">/</span>
      <a href="catalogo.php?tab=produtos&categoria=<?= urlencode($produto['categoria'] ?? '') ?>"><?= htmlspecialchars($produto['categoria'] ?? 'Produtos') ?></a>
      <span aria-hidden="true">/</span>
      <span class="breadcrumb-atual"><?= htmlspecialchars($produto['nome']) ?></span>
    </nav>

    <!-- FICHA DO PRODUTO ----------------------------------------------------->
    <section class="prod-detalhe">

      <div class="prod-detalhe-img">
        <?php if (!empty($produto['foto'])): ?>
          <img src="<?= htmlspecialchars($produto['foto']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
        <?php else: ?>
          <span class="prod-no-img">Sem imagem disponível</span>
        <?php endif; ?>
      </div>

      <div class="prod-detalhe-info">
        <span class="prod-categoria"><?= htmlspecialchars($produto['categoria'] ?? '') ?></span>
        <h1 class="prod-detalhe-nome"><?= htmlspecialchars($produto['nome']) ?></h1>

        <div class="prod-detalhe-meta">
          <?php if (!empty($produto['modelo'])): ?>
            <span class="prod-detalhe-modelo mono">Modelo: <?= htmlspecialchars($produto['modelo']) ?></span>
          <?php endif; ?>
          <?php if (!empty($produto['referencia'])): ?>
            <span class="prod-detalhe-ref mono">Ref.ª: <?= htmlspecialchars($produto['referencia']) ?></span>
          <?php endif; ?>
          <?php if (!empty($produto['marca'])): ?>
            <span class="prod-detalhe-marca">Marca: <?= htmlspecialchars($produto['marca']) ?></span>
          <?php endif; ?>
        </div>

        <p class="prod-detalhe-desc"><?= nl2br(htmlspecialchars($produto['descricao'] ?? 'Sem descrição disponível para este produto.')) ?></p>

        <div class="prod-detalhe-tags">
          <?php if (!empty($produto['eficiencia_energetica'])): ?>
            <span class="prod-eficiencia ef-<?= $efClasse ?>" title="Classe de eficiência energética">
              <?= htmlspecialchars($produto['eficiencia_energetica']) ?>
            </span>
          <?php endif; ?>
          <?php if (!empty($produto['data_fabrico'])): ?>
            <span class="prod-tag">Fabrico: <?= htmlspecialchars(date('m/Y', strtotime($produto['data_fabrico']))) ?></span>
          <?php endif; ?>
        </div>

        <div class="prod-detalhe-footer">
          <span class="prod-detalhe-preco"><?= CatalogoBLL::formatarPreco((float)($produto['preco_unitario'] ?? 0)) ?></span>
          <?php if ($semStock): ?>
            <span class="badge badge-off">Sem stock</span>
          <?php endif; ?>
          <div class="prod-detalhe-acoes">
            <button type="button" class="btn btn-primary" <?= $semStock ? 'disabled' : '' ?> onclick="adicionarAoCarrinho('produto', <?= (int) $produto['id'] ?>, '<?= htmlspecialchars($produto['nome'], ENT_QUOTES) ?>')">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
              <?= $semStock ? 'Sem stock disponível' : 'Adicionar ao carrinho' ?>
            </button>
            <button type="button" class="fav-toggle<?= $ehFavorito ? ' is-fav' : '' ?>" aria-pressed="<?= $ehFavorito ? 'true' : 'false' ?>" aria-label="Adicionar aos favoritos" onclick="alternarFavorito('produto', <?= (int) $produto['id'] ?>, '<?= htmlspecialchars($produto['nome'], ENT_QUOTES) ?>', this)">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="<?= $ehFavorito ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2"><path d="M12 17.3 5.8 21l1.6-7.1L2 9.3l7.2-.6L12 2l2.8 6.7 7.2.6-4.9 4.6 1.6 7.1z"/></svg>
            </button>
            <a href="catalogo.php?tab=pecas&serie=" class="btn btn-ghost">Ver peças por nº de série</a>
            <?php if (!empty($produto['eficiencia_energetica'])): ?>
              <a href="comparar_produtos.php?produto1=<?= (int) $produto['id'] ?>" class="btn btn-ghost">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18.7 8 13 13.7l-3-3L7 13.6"/></svg>
                Comparar poupança energética
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTEÚDO DE APOIO ----------------------------------------------------->
    <?php if (!empty($conteudosApoio)): ?>
    <section class="prod-apoio" aria-labelledby="apoio-titulo">
      <div class="prod-compativeis-header">
        <h2 id="apoio-titulo">Tutoriais</h2>
        <p>Vídeos e materiais de apoio para tirares o máximo partido deste produto.</p>
      </div>
      <div class="prod-apoio-grid">
        <?php foreach ($conteudosApoio as $c): ?>
        <div class="prod-apoio-card">
          <div class="prod-apoio-capa"><?= htmlspecialchars($c['titulo'], ENT_QUOTES, 'UTF-8') ?></div>
          <video src="../<?= htmlspecialchars($c['conteudo'], ENT_QUOTES, 'UTF-8') ?>" controls playsinline></video>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <!-- COMPONENTES E ACESSÓRIOS COMPATÍVEIS --------------------------------->
    <section class="prod-compativeis" aria-labelledby="compativeis-titulo">
      <div class="prod-compativeis-header">
        <h2 id="compativeis-titulo">Componentes e acessórios compatíveis</h2>
        <p>Peças de substituição e acessórios originais Meireles validados para este produto.</p>
      </div>

      <?php if ($totalCompativeis === 0): ?>
        <p class="cat-empty">Ainda não há peças ou acessórios associados a este produto.</p>
      <?php else: ?>

        <?php if (!empty($pecas)): ?>
          <h3 class="prod-compativeis-subtitulo">Peças de substituição (<?= count($pecas) ?>)</h3>
          <div class="pecas-lista--grid">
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
                  <span class="prod-categoria">Peça</span>
                  <h4 class="prod-nome"><?= htmlspecialchars($p['nome']) ?></h4>
                  <?php if (!empty($p['referencia'])): ?>
                    <span class="mono peca-ref"><?= htmlspecialchars($p['referencia']) ?></span>
                  <?php endif; ?>
                  <div class="prod-footer">
                    <span class="prod-preco"><?= CatalogoBLL::formatarPreco((float)$p['preco']) ?></span>
                    <span class="badge-orig">Original</span>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($acessorios)): ?>
          <h3 class="prod-compativeis-subtitulo">Acessórios (<?= count($acessorios) ?>)</h3>
          <div class="pecas-lista--grid">
            <?php foreach ($acessorios as $a): ?>
              <a class="peca-card" href="peca.php?id=<?= (int)$a['id'] ?>">
                <div class="peca-card-img">
                  <?php if (!empty($a['foto'])): ?>
                    <img src="<?= htmlspecialchars($a['foto']) ?>" alt="<?= htmlspecialchars($a['nome']) ?>">
                  <?php else: ?>
                    <span class="prod-no-img">—</span>
                  <?php endif; ?>
                </div>
                <div class="peca-card-body">
                  <span class="prod-categoria">Acessório</span>
                  <h4 class="prod-nome"><?= htmlspecialchars($a['nome']) ?></h4>
                  <?php if (!empty($a['referencia'])): ?>
                    <span class="mono peca-ref"><?= htmlspecialchars($a['referencia']) ?></span>
                  <?php endif; ?>
                  <div class="prod-footer">
                    <span class="prod-preco"><?= CatalogoBLL::formatarPreco((float)$a['preco']) ?></span>
                    <span class="badge-orig">Original</span>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

      <?php endif; ?>
    </section>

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
</script>
<script src="../JS/carrinho.js"></script>
<script src="../JS/favoritos.js"></script>

</body>
</html>
