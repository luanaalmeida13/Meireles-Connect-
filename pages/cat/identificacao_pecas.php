<?php
require_once '../../includes/bll/catBLL.php';

if (!sessaoIniciada() || !ehTipo('cat')) {
    header('Location: ../login.php');
    exit;
}

$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if (isset($_POST['responder'])) {
        $pecaId = (int) ($_POST['peca_id'] ?? 0);
        $res = responderIdentificacaoPecaCat($id, utilizadorId(), $pecaId > 0 ? $pecaId : null, $_POST['resposta'] ?? '');
        $erros   = $res['erros'];
        $sucesso = $res['sucesso'];
        if ($sucesso) {
            header('Location: identificacao_pecas.php?ok=1');
            exit;
        }
    } elseif (isset($_POST['rejeitar'])) {
        rejeitarIdentificacaoPecaCat($id, utilizadorId(), $_POST['resposta'] ?? '');
        header('Location: identificacao_pecas.php?ok=1');
        exit;
    }
}

$msg = isset($_GET['ok']) ? 'Resposta registada com sucesso.' : null;

$pedidos = obterPedidosIdentificacaoPecaParaCat();
$pecas   = obterPecasParaIdentificacao();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Identificação de peças — Área CAT</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/identificarPeca.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="garantias wrap">

  <?php if ($msg): ?>
    <div class="auth-alert auth-alert--ok" role="status" style="margin-bottom:24px"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Área CAT</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Pedidos de identificação de peça</h1>
    <p>Qualquer técnico pode responder a estes pedidos, identificando a peça correspondente.</p>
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

            <?php if ($p['estado'] === 'pendente'): ?>
              <form class="auth-form cat-peca-form" action="identificacao_pecas.php" method="post">
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <div class="field">
                  <label for="peca_id_<?= (int) $p['id'] ?>">Peça do catálogo (se existir)</label>
                  <select id="peca_id_<?= (int) $p['id'] ?>" name="peca_id">
                    <option value="">— Sem correspondência no catálogo —</option>
                    <?php foreach ($pecas as $pe): ?>
                      <option value="<?= (int) $pe['id'] ?>"><?= htmlspecialchars($pe['nome'], ENT_QUOTES, 'UTF-8') ?><?= $pe['referencia'] ? ' (' . htmlspecialchars($pe['referencia'], ENT_QUOTES, 'UTF-8') . ')' : '' ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="field">
                  <label for="resposta_<?= (int) $p['id'] ?>">Nota / referência adicional</label>
                  <input id="resposta_<?= (int) $p['id'] ?>" name="resposta" type="text" placeholder="Ex: referência, observações...">
                </div>
                <div class="cat-peca-acoes">
                  <button type="submit" name="responder" value="1" class="btn btn-primary btn-sm">Identificar peça</button>
                  <button type="submit" name="rejeitar" value="1" class="btn btn-ghost btn-sm">Rejeitar pedido</button>
                </div>
              </form>
            <?php else: ?>
              <p><strong>Resposta:</strong> <?= htmlspecialchars($p['peca_nome'] ?? ($p['resposta'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></p>
              <?php if (!empty($p['cat_nome'])): ?><p class="cat-peca-data">Respondido por <?= htmlspecialchars($p['cat_nome'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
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
