<?php
require_once '../includes/session.php';
require_once '../includes/bll/favoritoBLL.php';
require_once '../includes/bll/catalogoBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    $resultado = ['sucesso' => false, 'favorito' => false];
    if ($acao === 'alternar' && $id > 0) {
        $resultado = favoritoBLL_alternar($tipo, $id);
    } elseif ($acao === 'remover' && $id > 0) {
        favoritoBLL_remover($tipo, $id);
        $resultado = ['sucesso' => true, 'favorito' => false];
    }

    $ehAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    if ($ehAjax) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'sucesso'     => $resultado['sucesso'],
            'favorito'    => $resultado['favorito'],
            'total_itens' => favoritoBLL_contarItens(),
        ]);
        exit;
    }

    header('Location: favoritos.php');
    exit;
}

$itens = favoritoBLL_obterItens();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Favoritos — Meireles Connect</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../CSS/index.css">
  <link rel="stylesheet" href="../CSS/carrinho.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap carrinho-page">

  <nav class="breadcrumb" aria-label="Navegação estrutural">
    <a href="../index.php">Início</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-atual">Favoritos</span>
  </nav>

  <h1 class="carrinho-titulo">Os meus favoritos</h1>

  <?php if (empty($itens)): ?>

    <div class="carrinho-vazio">
      <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 17.3 5.8 21l1.6-7.1L2 9.3l7.2-.6L12 2l2.8 6.7 7.2.6-4.9 4.6 1.6 7.1z"/></svg>
      <h2>Ainda não tens favoritos</h2>
      <p>Explora o catálogo e marca produtos, peças ou consumíveis com a estrela.</p>
      <a href="catalogo.php" class="btn btn-primary">Ver catálogo</a>
    </div>

  <?php else: ?>

    <div class="carrinho-layout">

      <section class="carrinho-itens" aria-label="Itens favoritos">
        <?php foreach ($itens as $item): ?>
          <article class="carrinho-item">
            <div class="carrinho-item-img">
              <?php if (!empty($item['foto'])): ?>
                <img src="<?= htmlspecialchars($item['foto']) ?>" alt="<?= htmlspecialchars($item['nome']) ?>">
              <?php else: ?>
                <span class="prod-no-img">—</span>
              <?php endif; ?>
            </div>

            <div class="carrinho-item-info">
              <span class="carrinho-item-tipo"><?= ['produto' => 'Produto', 'peca' => 'Peça', 'consumivel' => 'Consumível'][$item['tipo']] ?></span>
              <h3 class="carrinho-item-nome"><a href="<?= $item['tipo'] ?>.php?id=<?= (int) $item['id'] ?>"><?= htmlspecialchars($item['nome']) ?></a></h3>
              <span class="carrinho-item-preco-unit"><?= CatalogoBLL::formatarPreco($item['preco']) ?></span>
            </div>

            <button type="button" class="btn btn-primary btn-sm" onclick="adicionarAoCarrinho('<?= $item['tipo'] ?>', <?= (int) $item['id'] ?>, '<?= htmlspecialchars($item['nome'], ENT_QUOTES) ?>')">
              Adicionar ao carrinho
            </button>

            <form action="favoritos.php" method="post">
              <input type="hidden" name="acao" value="remover">
              <input type="hidden" name="tipo" value="<?= htmlspecialchars($item['tipo']) ?>">
              <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
              <button type="submit" class="carrinho-item-remover" aria-label="Remover <?= htmlspecialchars($item['nome']) ?> dos favoritos">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
              </button>
            </form>
          </article>
        <?php endforeach; ?>
      </section>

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
</script>
<script src="../JS/carrinho.js"></script>

</body>
</html>
