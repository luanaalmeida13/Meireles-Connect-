<?php
require_once '../includes/session.php';
require_once '../includes/bll/carrinhoBLL.php';
require_once '../includes/bll/catalogoBLL.php';
require_once '../includes/dal/stockDAL.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    $resultadoAcao = ['erros' => ['Pedido inválido.'], 'sucesso' => false];
    if ($acao === 'adicionar' && $id > 0) {
        $resultadoAcao = carrinhoBLL_adicionarItem($tipo, $id, 1);
    } elseif ($acao === 'atualizar' && $id > 0) {
        carrinhoBLL_atualizarQuantidade($tipo, $id, (int) ($_POST['quantidade'] ?? 1));
        $resultadoAcao = ['erros' => [], 'sucesso' => true];
    } elseif ($acao === 'remover' && $id > 0) {
        carrinhoBLL_removerItem($tipo, $id);
        $resultadoAcao = ['erros' => [], 'sucesso' => true];
    } elseif ($acao === 'esvaziar') {
        foreach (carrinhoBLL_obterItens() as $item) {
            carrinhoBLL_removerItem($item['tipo'], $item['id']);
        }
        $resultadoAcao = ['erros' => [], 'sucesso' => true];
    }

    $ehAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    if ($ehAjax) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'sucesso'     => $resultadoAcao['sucesso'],
            'erro'        => $resultadoAcao['erros'][0] ?? null,
            'total_itens' => carrinhoBLL_contarItens(),
        ]);
        exit;
    }

    header('Location: carrinho.php');
    exit;
}

$itens          = carrinhoBLL_obterItens();
$total          = carrinhoBLL_calcularTotal($itens);
$podeEncomendar = carrinhoBLL_ehConsumidor();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrinho — Meireles Connect</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../CSS/carrinho.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap carrinho-page">

  <nav class="breadcrumb" aria-label="Navegação estrutural">
    <a href="../index.php">Início</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-atual">Carrinho</span>
  </nav>

  <h1 class="carrinho-titulo">O meu carrinho</h1>

  <?php if (empty($itens)): ?>

    <div class="carrinho-vazio">
      <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
      <h2>O teu carrinho está vazio</h2>
      <p>Explora o catálogo e adiciona produtos, peças ou consumíveis.</p>
      <a href="catalogo.php" class="btn btn-primary">Ver catálogo</a>
    </div>

  <?php else: ?>

    <div class="carrinho-layout">

      <section class="carrinho-itens" aria-label="Itens no carrinho">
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
              <h3 class="carrinho-item-nome"><?= htmlspecialchars($item['nome']) ?></h3>
              <span class="carrinho-item-preco-unit"><?= CatalogoBLL::formatarPreco($item['preco']) ?> / un.</span>
            </div>

            <form class="carrinho-item-qtd" action="carrinho.php" method="post">
              <input type="hidden" name="acao" value="atualizar">
              <input type="hidden" name="tipo" value="<?= htmlspecialchars($item['tipo']) ?>">
              <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
              <?php $stockItem = stockDAL_totalStock($item['tipo'], $item['id']); ?>
              <label class="sr-only" for="qtd-<?= $item['tipo'] ?>-<?= $item['id'] ?>">Quantidade</label>
              <input type="number" min="1" max="<?= $stockItem !== null ? min(99, $stockItem) : 99 ?>" name="quantidade" value="<?= (int) $item['quantidade'] ?>"
                     id="qtd-<?= $item['tipo'] ?>-<?= $item['id'] ?>" onchange="this.form.submit()">
            </form>

            <span class="carrinho-item-subtotal"><?= CatalogoBLL::formatarPreco($item['subtotal']) ?></span>

            <form action="carrinho.php" method="post">
              <input type="hidden" name="acao" value="remover">
              <input type="hidden" name="tipo" value="<?= htmlspecialchars($item['tipo']) ?>">
              <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
              <button type="submit" class="carrinho-item-remover" aria-label="Remover <?= htmlspecialchars($item['nome']) ?>">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
              </button>
            </form>
          </article>
        <?php endforeach; ?>

        <form action="carrinho.php" method="post" class="carrinho-esvaziar">
          <input type="hidden" name="acao" value="esvaziar">
          <button type="submit" class="btn-link-danger">Esvaziar carrinho</button>
        </form>
      </section>

      <aside class="carrinho-resumo">
        <h2>Resumo</h2>
        <div class="carrinho-resumo-linha">
          <span>Subtotal</span>
          <span><?= CatalogoBLL::formatarPreco($total) ?></span>
        </div>
        <div class="carrinho-resumo-linha carrinho-resumo-total">
          <span>Total</span>
          <span><?= CatalogoBLL::formatarPreco($total) ?></span>
        </div>

        <?php if ($podeEncomendar): ?>
          <a href="checkout.php" class="btn btn-primary carrinho-btn-checkout">Finalizar encomenda</a>
        <?php elseif (sessaoIniciada()): ?>
          <p class="carrinho-aviso">Apenas contas de cliente podem finalizar encomendas.</p>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary carrinho-btn-checkout">Iniciar sessão para finalizar</a>
          <p class="carrinho-aviso">O teu carrinho fica guardado e é transferido automaticamente para a tua conta assim que iniciares sessão.</p>
        <?php endif; ?>
      </aside>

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

</body>
</html>
