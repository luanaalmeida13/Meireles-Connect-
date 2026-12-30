<?php
require_once '../../includes/bll/lojaBLL.php';
require_once '../../includes/bll/avaliacaoBLL.php';

if (!sessaoIniciada() || !ehTipo('responsavel')) {
    header('Location: ../login.php');
    exit;
}

$lojaId = obterLojaIdDoResponsavel(utilizadorId());
if ($lojaId === null) {
    header('Location: ../login.php');
    exit;
}

$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produto_id'])) {
    $res = adicionarStockProdutoDaLoja($lojaId, (int) $_POST['produto_id'], (int) ($_POST['quantidade'] ?? 0));
    $msg = $res['sucesso'] ? ['ok', 'Stock atualizado com sucesso.'] : ['erro', implode(' ', $res['erros'])];
}

$verAvaliacoesId = isset($_GET['avaliacoes']) ? (int) $_GET['avaliacoes'] : null;
$produtoAvaliacoes = $verAvaliacoesId ? listarAvaliacoesDoProduto($verAvaliacoesId) : null;
$resumoAvaliacoes = $verAvaliacoesId ? obterResumoAvaliacoesProduto($verAvaliacoesId) : null;

$stock = obterStockDaLoja($lojaId);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de stock — Área Responsável de Loja</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaAdmin.css">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="garantias wrap">

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Área Responsável de Loja</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Gestão de stock</h1>
    <p>Consulta o stock dos produtos da tua loja e adiciona unidades quando chega mercadoria.</p>
  </div>

  <?php if ($msg): ?>
    <div class="auth-alert auth-alert--<?= $msg[0] === 'ok' ? 'ok' : 'err' ?>" role="status" style="margin-bottom:24px">
      <?= htmlspecialchars($msg[1], ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <?php if ($verAvaliacoesId): ?>
    <div class="adm-form-card" id="cardAvaliacoes">
      <h2>Avaliações do produto #<?= $verAvaliacoesId ?></h2>
      <p><strong>Média:</strong> <?= number_format((float) $resumoAvaliacoes['media'], 1) ?> ★ (<?= (int) $resumoAvaliacoes['total'] ?> avaliações)</p>
      <?php if (empty($produtoAvaliacoes)): ?>
        <p>Ainda não existem avaliações para este produto.</p>
      <?php else: ?>
        <?php foreach ($produtoAvaliacoes as $av): ?>
          <div style="padding:10px 0;border-top:1px solid var(--border)">
            <span class="cat-estrelas"><?= str_repeat('★', (int) $av['pontuacao']) . str_repeat('☆', 5 - (int) $av['pontuacao']) ?></span>
            <span> — <?= htmlspecialchars($av['consumidor_nome'] ?? 'Consumidor', ENT_QUOTES, 'UTF-8') ?> · <?= date('d/m/Y', strtotime($av['data'])) ?></span>
            <?php if (!empty($av['comentario'])): ?><p>"<?= nl2br(htmlspecialchars($av['comentario'], ENT_QUOTES, 'UTF-8')) ?>"</p><?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
      <div class="adm-form-actions"><a href="stock.php" class="btn btn-ghost">Voltar à lista</a></div>
    </div>
  <?php endif; ?>

  <?php if (empty($stock)): ?>

    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-6 9 6v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      <h2>Sem produtos no catálogo</h2>
      <p>Ainda não existem produtos para mostrar.</p>
    </div>

  <?php else: ?>

    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead>
          <tr><th>Produto</th><th>Referência</th><th>Categoria</th><th>Stock atual</th><th>Adicionar stock</th><th>Ações</th></tr>
        </thead>
        <tbody>
          <?php foreach ($stock as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?><?= $p['modelo'] ? ' — ' . htmlspecialchars($p['modelo'], ENT_QUOTES, 'UTF-8') : '' ?></td>
              <td class="adm-td-nowrap"><?= htmlspecialchars($p['referencia'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($p['categoria'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
              <td class="adm-td-nowrap"><span class="badge <?= (int) $p['quantidade_disponivel'] > 0 ? 'badge-on' : 'badge-off' ?>"><?= (int) $p['quantidade_disponivel'] ?> un.</span></td>
              <td class="adm-td-nowrap">
                <form method="post" class="adm-table-actions" style="flex-wrap:nowrap">
                  <input type="hidden" name="produto_id" value="<?= (int) $p['produto_id'] ?>">
                  <input type="number" name="quantidade" min="1" value="1" required style="width:70px; padding:7px 9px; border-radius:8px; border:1px solid var(--border)">
                  <button type="submit" class="btn-extender">Adicionar</button>
                </form>
              </td>
              <td class="adm-table-actions">
                <a class="adm-icon-link" href="stock.php?avaliacoes=<?= (int) $p['produto_id'] ?>#cardAvaliacoes" title="Ver avaliações">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  <?php endif; ?>

</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
