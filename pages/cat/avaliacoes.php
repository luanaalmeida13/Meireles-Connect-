<?php
require_once '../../includes/bll/catBLL.php';

if (!sessaoIniciada() || !ehTipo('cat')) {
    header('Location: ../login.php');
    exit;
}

$avaliacoes = obterAvaliacoesDoCat(utilizadorId());
$resumo     = obterResumoAvaliacoesDoCat(utilizadorId());
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Avaliações — Área CAT</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="garantias wrap">

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Área CAT</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>As minhas avaliações</h1>
    <p>O que os clientes disseram sobre as assistências que prestaste.</p>
  </div>

  <div class="cat-aval-resumo">
    <div class="cat-aval-media"><?= number_format((float) $resumo['media'], 1) ?> <span>★</span></div>
    <p><?= (int) $resumo['total'] ?> <?= (int) $resumo['total'] === 1 ? 'avaliação' : 'avaliações' ?> no total</p>
  </div>

  <?php if (empty($avaliacoes)): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
      <h2>Ainda sem avaliações</h2>
      <p>Quando um cliente avaliar uma assistência tua, aparece aqui.</p>
    </div>
  <?php else: ?>
    <div class="garantias-grid">
      <?php foreach ($avaliacoes as $a): ?>
        <article class="garantia-card is-ativa">
          <div class="garantia-body">
            <div class="garantia-top">
              <span class="garantia-cat">Pedido #<?= (int) $a['pedido_id'] ?></span>
              <span class="cat-estrelas"><?= str_repeat('★', (int) $a['pontuacao']) . str_repeat('☆', 5 - (int) $a['pontuacao']) ?></span>
            </div>
            <h3><?= htmlspecialchars($a['produto_nome'] ?? 'Equipamento', ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="garantia-modelo"><?= htmlspecialchars($a['consumidor_nome'] ?? '—', ENT_QUOTES, 'UTF-8') ?> · <?= date('d/m/Y', strtotime($a['data'])) ?></p>
            <?php if (!empty($a['comentario'])): ?>
              <p>"<?= nl2br(htmlspecialchars($a['comentario'], ENT_QUOTES, 'UTF-8')) ?>"</p>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

</body>
</html>
