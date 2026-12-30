<?php
require_once '../includes/data/receitas.php';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Receitas — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/receita.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="receita-main">
  <div class="wrap">
    <div class="section-header">
      <div class="section-kicker">A Marca · acesso livre</div>
      <h1 id="rec-title">Receitas e dicas para o teu fogão</h1>
      <p>Conteúdo gratuito, sem registo — receitas e sugestões para cada equipamento.</p>
    </div>

    <div class="rec-grid" role="list" aria-label="Todas as receitas">
      <?php foreach (obterReceitas() as $r): ?>
      <a class="rec-card" href="receita.php?slug=<?= urlencode($r['slug']) ?>" role="listitem" aria-label="Receita: <?= htmlspecialchars($r['titulo'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($r['meta'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="rec-video-thumb">
          <img src="../<?= htmlspecialchars($r['imagem'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($r['titulo'], ENT_QUOTES, 'UTF-8') ?>">
          <span class="rec-play" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
        </div>
        <div class="rec-body">
          <span class="rec-free">Acesso livre</span>
          <h3><?= htmlspecialchars($r['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
          <div class="rec-meta"><?= htmlspecialchars($r['meta'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
