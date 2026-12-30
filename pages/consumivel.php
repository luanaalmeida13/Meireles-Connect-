<?php
require_once '../includes/session.php';
require_once '../includes/bll/catalogoBLL.php';
require_once '../includes/bll/favoritoBLL.php';

$consumivelId = (int)($_GET['id'] ?? 0);

if ($consumivelId <= 0) {
    header('Location: catalogo.php?tab=consumiveis');
    exit;
}

$detalhe    = CatalogoBLL::obterDetalheConsumivel($consumivelId);
$consumivel = $detalhe['consumivel'];
$ehFavorito = $consumivel ? favoritoBLL_estaNosFavoritos('consumivel', $consumivelId) : false;

if (!$consumivel) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $consumivel ? htmlspecialchars($consumivel['nome']) . ' — Meireles Connect' : 'Consumível não encontrado — Meireles Connect' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../CSS/consumivel.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap produto-page">

  <?php if (!$consumivel): ?>

    <div class="prod-naoencontrado">
      <h1>Consumível não encontrado</h1>
      <p>O consumível que procuras pode ter sido descontinuado ou o endereço está incorreto.</p>
      <a href="catalogo.php?tab=consumiveis" class="btn btn-primary">Voltar ao catálogo</a>
    </div>

  <?php else: ?>

    <!-- BREADCRUMB --------------------------------------------------------->
    <nav class="breadcrumb" aria-label="Navegação estrutural">
      <a href="catalogo.php?tab=consumiveis">Catálogo</a>
      <span aria-hidden="true">/</span>
      <a href="catalogo.php?tab=consumiveis&tipo=<?= urlencode($consumivel['tipo'] ?? '') ?>"><?= htmlspecialchars($consumivel['tipo'] ?? 'Consumíveis') ?></a>
      <span aria-hidden="true">/</span>
      <span class="breadcrumb-atual"><?= htmlspecialchars($consumivel['nome']) ?></span>
    </nav>

    <!-- FICHA DO CONSUMÍVEL --------------------------------------------------->
    <section class="prod-detalhe">

      <div class="prod-detalhe-img">
        <?php if (!empty($consumivel['foto'])): ?>
          <img src="<?= htmlspecialchars($consumivel['foto']) ?>" alt="<?= htmlspecialchars($consumivel['nome']) ?>">
        <?php else: ?>
          <span class="prod-no-img">Sem imagem disponível</span>
        <?php endif; ?>
      </div>

      <div class="prod-detalhe-info">
        <span class="prod-categoria"><?= htmlspecialchars($consumivel['tipo'] ?? 'Consumível') ?></span>
        <h1 class="prod-detalhe-nome"><?= htmlspecialchars($consumivel['nome']) ?></h1>

        <p class="prod-detalhe-desc"><?= nl2br(htmlspecialchars($consumivel['descricao'] ?? 'Sem descrição disponível para este consumível.')) ?></p>

        <div class="prod-detalhe-footer">
          <span class="prod-detalhe-preco"><?= CatalogoBLL::formatarPreco((float)($consumivel['preco'] ?? 0)) ?></span>
          <div class="prod-detalhe-acoes">
            <button type="button" class="btn btn-primary" onclick="adicionarAoCarrinho('consumivel', <?= (int) $consumivel['id'] ?>, '<?= htmlspecialchars($consumivel['nome'], ENT_QUOTES) ?>')">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
              Adicionar ao carrinho
            </button>
            <button type="button" class="fav-toggle<?= $ehFavorito ? ' is-fav' : '' ?>" aria-pressed="<?= $ehFavorito ? 'true' : 'false' ?>" aria-label="Adicionar aos favoritos" onclick="alternarFavorito('consumivel', <?= (int) $consumivel['id'] ?>, '<?= htmlspecialchars($consumivel['nome'], ENT_QUOTES) ?>', this)">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="<?= $ehFavorito ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2"><path d="M12 17.3 5.8 21l1.6-7.1L2 9.3l7.2-.6L12 2l2.8 6.7 7.2.6-4.9 4.6 1.6 7.1z"/></svg>
            </button>
            <a href="catalogo.php?tab=consumiveis" class="btn btn-ghost">Voltar à lista</a>
          </div>
        </div>
      </div>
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
