<?php
require_once '../includes/session.php';
require_once '../includes/bll/catalogoBLL.php';
require_once '../includes/bll/favoritoBLL.php';
require_once '../includes/dal/conteudoApoioDAL.php';

$pecaId = (int)($_GET['id'] ?? 0);

if ($pecaId <= 0) {
    header('Location: catalogo.php?tab=pecas');
    exit;
}

$detalhe = CatalogoBLL::obterDetalhePeca($pecaId);
$peca    = $detalhe['peca'];
$ehFavorito = $peca ? favoritoBLL_estaNosFavoritos('peca', $pecaId) : false;

if (!$peca) {
    http_response_code(404);
}

$produtos     = $detalhe['produtos']     ?? [];
$alternativas = $detalhe['alternativas'] ?? [];
$ehAcessorio  = $peca && ($peca['tipo'] ?? 'peca') === 'acessorio';
$conteudosApoio = $peca ? conteudoApoioDAL_listarPorPeca($pecaId) : [];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $peca ? htmlspecialchars($peca['nome']) . ' — Meireles Connect' : 'Peça não encontrada — Meireles Connect' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../CSS/peca.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap produto-page">

  <?php if (!$peca): ?>

    <div class="prod-naoencontrado">
      <h1>Peça não encontrada</h1>
      <p>A peça ou acessório que procuras pode ter sido descontinuado ou o endereço está incorreto.</p>
      <a href="catalogo.php?tab=pecas" class="btn btn-primary">Voltar ao catálogo</a>
    </div>

  <?php else: ?>

    <!-- BREADCRUMB --------------------------------------------------------->
    <nav class="breadcrumb" aria-label="Navegação estrutural">
      <a href="catalogo.php?tab=pecas">Catálogo</a>
      <span aria-hidden="true">/</span>
      <a href="catalogo.php?tab=pecas&tipo=<?= urlencode($peca['tipo'] ?? '') ?>"><?= $ehAcessorio ? 'Acessórios' : 'Peças de substituição' ?></a>
      <span aria-hidden="true">/</span>
      <span class="breadcrumb-atual"><?= htmlspecialchars($peca['nome']) ?></span>
    </nav>

    <!-- FICHA DA PEÇA -------------------------------------------------------->
    <section class="prod-detalhe">

      <div class="prod-detalhe-img">
        <?php if (!empty($peca['foto'])): ?>
          <img src="<?= htmlspecialchars($peca['foto']) ?>" alt="<?= htmlspecialchars($peca['nome']) ?>">
        <?php else: ?>
          <span class="prod-no-img">Sem imagem disponível</span>
        <?php endif; ?>
      </div>

      <div class="prod-detalhe-info">
        <span class="prod-categoria"><?= $ehAcessorio ? 'Acessório' : 'Peça de substituição' ?></span>
        <h1 class="prod-detalhe-nome"><?= htmlspecialchars($peca['nome']) ?></h1>

        <div class="prod-detalhe-meta">
          <?php if (!empty($peca['referencia'])): ?>
            <span class="prod-detalhe-ref mono">Ref.ª: <?= htmlspecialchars($peca['referencia']) ?></span>
          <?php endif; ?>
          <?php if (!empty($peca['marca'])): ?>
            <span class="prod-detalhe-marca">Marca: <?= htmlspecialchars($peca['marca']) ?></span>
          <?php endif; ?>
        </div>

        <p class="prod-detalhe-desc">Peça original Meireles, validada para os equipamentos compatíveis listados em baixo.</p>

        <div class="prod-detalhe-tags">
          <span class="badge-orig">Original</span>
        </div>

        <div class="prod-detalhe-footer">
          <span class="prod-detalhe-preco"><?= CatalogoBLL::formatarPreco((float)($peca['preco'] ?? 0)) ?></span>
          <div class="prod-detalhe-acoes">
            <button type="button" class="btn btn-primary" onclick="adicionarAoCarrinho('peca', <?= (int) $peca['id'] ?>, '<?= htmlspecialchars($peca['nome'], ENT_QUOTES) ?>')">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
              Adicionar ao carrinho
            </button>
            <button type="button" class="fav-toggle<?= $ehFavorito ? ' is-fav' : '' ?>" aria-pressed="<?= $ehFavorito ? 'true' : 'false' ?>" aria-label="Adicionar aos favoritos" onclick="alternarFavorito('peca', <?= (int) $peca['id'] ?>, '<?= htmlspecialchars($peca['nome'], ENT_QUOTES) ?>', this)">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="<?= $ehFavorito ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2"><path d="M12 17.3 5.8 21l1.6-7.1L2 9.3l7.2-.6L12 2l2.8 6.7 7.2.6-4.9 4.6 1.6 7.1z"/></svg>
            </button>
            <a href="catalogo.php?tab=pecas" class="btn btn-ghost">Voltar à lista</a>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTEÚDO DE APOIO ----------------------------------------------------->
    <?php if (!empty($conteudosApoio)): ?>
    <section class="prod-apoio" aria-labelledby="apoio-titulo">
      <div class="prod-compativeis-header">
        <h2 id="apoio-titulo">Tutoriais</h2>
        <p>Vídeos e materiais de apoio para esta <?= $ehAcessorio ? 'acessório' : 'peça' ?>.</p>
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

    <!-- PRODUTOS COMPATÍVEIS -------------------------------------------------->
    <section class="prod-compativeis" aria-labelledby="produtos-titulo">
      <div class="prod-compativeis-header">
        <h2 id="produtos-titulo">Produtos compatíveis</h2>
        <p>Equipamentos Meireles em que esta <?= $ehAcessorio ? 'acessório' : 'peça' ?> pode ser utilizada.</p>
      </div>

      <?php if (empty($produtos)): ?>
        <p class="cat-empty">Ainda não há produtos associados a esta <?= $ehAcessorio ? 'acessório' : 'peça' ?>.</p>
      <?php else: ?>
        <div class="prod-grid">
          <?php foreach ($produtos as $p): ?>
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
                <div class="prod-footer">
                  <span class="prod-preco"><?= CatalogoBLL::formatarPreco((float)$p['preco_unitario']) ?></span>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- PEÇAS ALTERNATIVAS / SUBSTITUTAS -------------------------------------->
    <?php if (!empty($alternativas)): ?>
    <section class="prod-compativeis" aria-labelledby="alternativas-titulo">
      <div class="prod-compativeis-header">
        <h2 id="alternativas-titulo">Alternativas compatíveis</h2>
        <p>Peças que podem substituir ou ser substituídas por esta referência.</p>
      </div>

      <div class="pecas-lista">
        <?php foreach ($alternativas as $alt): ?>
          <a class="peca-row" href="peca.php?id=<?= (int)$alt['id'] ?>">
            <div class="peca-info">
              <span class="peca-nome"><?= htmlspecialchars($alt['nome']) ?></span>
              <span class="peca-preco"><?= CatalogoBLL::formatarPreco((float)$alt['preco']) ?></span>
              <?php if (!empty($alt['observacoes'])): ?>
                <span class="peca-obs"><?= htmlspecialchars($alt['observacoes']) ?></span>
              <?php endif; ?>
            </div>
            <span class="badge-orig">Original</span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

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
