<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$pedidos = adminDAL_listarIdentificacoesPeca();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Identificação de peças — Área Administrador</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/identificarPeca.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaAdmin.css">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="garantias wrap">

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Área Administrador</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Pedidos de identificação de peça</h1>
    <p>Vista global de consulta. A resposta a cada pedido é dada pelos técnicos (CAT).</p>
  </div>

  <?php if (empty($pedidos)): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/></svg>
      <h2>Sem pedidos de identificação</h2>
      <p>Quando um cliente pedir a identificação de uma peça, aparece aqui.</p>
    </div>
  <?php else: ?>
    <div class="cat-pecas-lista">
      <?php foreach ($pedidos as $p): ?>
        <article class="cat-peca-card">
          <div class="cat-peca-media">
            <?php if (!empty($p['foto'])): ?>
              <button type="button" class="cat-peca-zoom" data-foto="../../<?= htmlspecialchars($p['foto'], ENT_QUOTES, 'UTF-8') ?>" aria-label="Ver fotografia em detalhe">
                <img src="../../<?= htmlspecialchars($p['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Fotografia da peça">
              </button>
            <?php endif; ?>
          </div>
          <div class="cat-peca-info">
            <div class="cat-peca-top">
              <span class="badge <?= $p['estado'] === 'identificada' ? 'badge-on' : ($p['estado'] === 'rejeitada' ? 'badge-rej' : 'badge-pend') ?>">
                <?= $p['estado'] === 'identificada' ? 'Identificada' : ($p['estado'] === 'rejeitada' ? 'Rejeitada' : 'Pendente') ?>
              </span>
              <span class="cat-peca-data"><?= date('d/m/Y', strtotime($p['data_pedido'])) ?></span>
            </div>
            <p><strong>Cliente:</strong> <?= htmlspecialchars($p['consumidor_nome'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (!empty($p['descricao'])): ?>
              <p><strong>Descrição:</strong> <?= nl2br(htmlspecialchars($p['descricao'], ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
            <?php if ($p['estado'] !== 'pendente'): ?>
              <p><strong>Resposta:</strong> <?= htmlspecialchars($p['peca_nome'] ?? ($p['resposta'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></p>
              <?php if (!empty($p['cat_nome'])): ?><p class="cat-peca-data">Respondido por <?= htmlspecialchars($p['cat_nome'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <?php else: ?>
              <p class="cat-peca-data">Ainda sem resposta de nenhum CAT.</p>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="cat-lightbox" id="catLightbox" hidden>
    <button type="button" class="cat-lightbox-close" id="catLightboxClose" aria-label="Fechar">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </button>
    <img src="" alt="Fotografia da peça em detalhe" id="catLightboxImg">
  </div>

</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
(() => {
  const lightbox = document.getElementById('catLightbox');
  const lightboxImg = document.getElementById('catLightboxImg');

  document.querySelectorAll('.cat-peca-zoom').forEach((botao) => {
    botao.addEventListener('click', () => {
      lightboxImg.src = botao.dataset.foto;
      lightbox.hidden = false;
    });
  });

  const fecharLightbox = () => { lightbox.hidden = true; lightboxImg.src = ''; };
  document.getElementById('catLightboxClose').addEventListener('click', fecharLightbox);
  lightbox.addEventListener('click', (e) => { if (e.target === lightbox) fecharLightbox(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') fecharLightbox(); });
})();
</script>

</body>
</html>
