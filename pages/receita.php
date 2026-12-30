<?php
require_once '../includes/data/receitas.php';

$slug = $_GET['slug'] ?? '';
$receita = obterReceitaPorSlug($slug);

if ($receita === null) {
    header('Location: ../index.php#receitas');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($receita['titulo'], ENT_QUOTES, 'UTF-8') ?> — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/receita.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="receita-main">
  <div class="wrap receita-wrap">

    <a href="receitas.php" class="receita-voltar">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Voltar às receitas
    </a>

    <div class="receita-video-wrap">
      <video id="receitaVideo" src="../<?= htmlspecialchars($receita['video'], ENT_QUOTES, 'UTF-8') ?>" poster="../<?= htmlspecialchars($receita['imagem'], ENT_QUOTES, 'UTF-8') ?>" controls playsinline></video>
    </div>

    <div class="receita-head">
      <span class="rec-free">Acesso livre</span>
      <h1><?= htmlspecialchars($receita['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="receita-meta"><?= htmlspecialchars($receita['meta'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <div class="receita-conteudo">
      <div class="receita-ingredientes">
        <h2>Ingredientes</h2>
        <ul>
          <?php foreach ($receita['ingredientes'] as $ing): ?>
          <li><?= htmlspecialchars($ing, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="receita-passos">
        <h2>Modo de preparação</h2>
        <ol>
          <?php foreach ($receita['passos'] as $passo): ?>
          <li><?= htmlspecialchars($passo, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>

  </div>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
