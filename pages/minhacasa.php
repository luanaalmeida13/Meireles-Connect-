<?php
require_once '../includes/bll/garantiaBLL.php';
require_once '../includes/bll/avaliacaoBLL.php';
require_once '../includes/bll/catalogoBLL.php';
require_once '../includes/dal/catalogoDAL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$errosAvaliacao = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avaliar_produto'])) {
    $produtoIdAvaliar = (int) ($_POST['produto_id'] ?? 0);
    $res = avaliarProduto(utilizadorId(), $produtoIdAvaliar, $_POST);
    if ($res['sucesso']) {
        header('Location: minhacasa.php?avaliacao=ok#produto-' . $produtoIdAvaliar);
        exit;
    }
    $errosAvaliacao = $res['erros'];
}

$avaliarId = (int) ($_GET['avaliar'] ?? 0);
$msgCasa = (isset($_GET['avaliacao']) && $_GET['avaliacao'] === 'ok') ? 'Avaliação registada com sucesso. Obrigado pelo teu feedback!' : null;

$produtosCasa = obterGarantiasDoConsumidor(utilizadorId());

$consumoAnualTotal = 0.0;
foreach ($produtosCasa as $p) {
    $consumoAnualTotal += CatalogoBLL::estimarConsumoAnual($p);
}
$consumoMensalKwh = $consumoAnualTotal / 12;
$custoMensalEur = $consumoMensalKwh * 0.22;

$sugestoesPoupanca = CatalogoBLL::listarAlternativasMaisEficientes($produtosCasa);

$categoriasPossuidas = array_values(array_unique(array_filter(array_column($produtosCasa, 'categoria'))));
$produtoIdsPossuidos = array_map('intval', array_column($produtosCasa, 'produto_id'));
$recomendacoes = $categoriasPossuidas
    ? CatalogoBLL::listarRecomendacoesComplementares($categoriasPossuidas, $produtoIdsPossuidos, 2)
    : [];

$fogoesDisponiveis = CatalogoDAL::getProdutos('Fogões');
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>A minha casa — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCliente.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/minhacasa.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/login.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<?php if (!empty($produtosCasa)): ?>
  <div class="energy-toast" id="energyToast" role="status">
    <button type="button" class="energy-toast-close" id="energyToastClose" aria-label="Fechar">&times;</button>
    <div class="energy-toast-icon">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h7v8l10-12h-7z"/></svg>
    </div>
    <div class="energy-toast-body">
      <span class="energy-toast-title">Consumo energético estimado</span>
      <span class="energy-toast-value"><?= number_format($consumoMensalKwh, 0, ',', '.') ?> kWh<span class="energy-toast-unit">/mês</span></span>
      <span class="energy-toast-cost">≈ <?= number_format($custoMensalEur, 2, ',', '.') ?> € por mês, com base nos <?= count($produtosCasa) ?> equipamento<?= count($produtosCasa) === 1 ? '' : 's' ?> registados</span>
      <?php if (!empty($sugestoesPoupanca)): ?>
        <button type="button" class="energy-toast-cta" id="energyToastCta">Quero poupar!</button>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!empty($sugestoesPoupanca)): ?>
    <div class="energy-savings-overlay" id="energySavingsOverlay">
      <div class="energy-savings-panel" role="dialog" aria-label="Sugestões para poupar energia">
        <button type="button" class="energy-savings-close" id="energySavingsClose" aria-label="Fechar">&times;</button>
        <h2>Podes poupar energia</h2>
        <p>Alternativas no catálogo com consumo estimado inferior aos equipamentos que já tens.</p>
        <div class="energy-savings-list">
          <?php foreach ($sugestoesPoupanca as $s): ?>
            <div class="energy-savings-item">
              <div class="energy-savings-atual">
                <span class="energy-savings-label">Tens</span>
                <span class="energy-savings-nome"><?= htmlspecialchars($s['atual']['produto_nome'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="energy-savings-kwh"><?= number_format($s['consumo_atual'], 0, ',', '.') ?> kWh/ano</span>
              </div>
              <div class="energy-savings-arrow" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </div>
              <div class="energy-savings-alt">
                <span class="energy-savings-label">Alternativa</span>
                <span class="energy-savings-nome"><?= htmlspecialchars($s['alternativa']['nome'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="energy-savings-kwh energy-savings-kwh--good"><?= number_format($s['consumo_alternativa'], 0, ',', '.') ?> kWh/ano</span>
              </div>
              <div class="energy-savings-poupanca">
                <span>Poupas até</span>
                <strong><?= number_format($s['poupanca_eur'], 2, ',', '.') ?> €/ano</strong>
                <a href="produto.php?id=<?= (int) $s['alternativa']['id'] ?>" class="btn btn-primary btn-sm">Ver produto</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>

<main class="garantias wrap">

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Pós-Venda</span>
      <a href="area_cliente.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>A minha casa</h1>
    <p>Todos os equipamentos Meireles registados em tua casa, com acesso rápido à garantia e assistência.</p>
  </div>

  <?php if (empty($produtosCasa)): ?>

    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9.5 12 3l9 6.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
      <h2>Ainda não tens equipamentos registados</h2>
      <p>Regista uma garantia para os teres aqui listados.</p>
    </div>

  <?php else: ?>

    <?php if ($msgCasa): ?>
      <div class="auth-alert auth-alert--ok" role="status" style="margin-bottom:24px"><?= htmlspecialchars($msgCasa, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="ac-casa-grid">
      <?php foreach ($produtosCasa as $p): ?>
        <?php $avaliacaoExistente = obterAvaliacaoProdutoDoConsumidor(utilizadorId(), (int) $p['produto_id']); ?>
        <article class="ac-casa-card" id="produto-<?= (int) $p['produto_id'] ?>">
          <div class="ac-casa-media">
            <?php if (!empty($p['produto_foto'])): ?>
              <img src="<?= htmlspecialchars($p['produto_foto'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['produto_nome'], ENT_QUOTES, 'UTF-8') ?>">
            <?php else: ?>
              <div class="ac-casa-noimg" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 15l5-5 4 4 3-3 6 6"/></svg></div>
            <?php endif; ?>
          </div>
          <div class="ac-casa-top">
            <div class="ac-casa-info">
              <span class="ac-casa-name"><?= htmlspecialchars($p['produto_nome'], ENT_QUOTES, 'UTF-8') ?></span>
              <span class="ac-casa-cat"><?= htmlspecialchars($p['categoria'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($p['modelo'], ENT_QUOTES, 'UTF-8') ?></span>
              <span class="ac-casa-cat mono">Nº série: <?= htmlspecialchars($p['numero_de_serie'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
          </div>
          <div class="ac-casa-actions">
            <a href="produto.php?id=<?= (int) $p['produto_id'] ?>" class="btn btn-ghost btn-sm">Ver detalhes</a>
            <a href="garantias.php" class="btn btn-ghost btn-sm">Ver garantia</a>
            <a href="assistencia.php?novo=1&produto_id=<?= (int) $p['produto_id'] ?>" class="btn btn-primary btn-sm">Pedir assistência</a>
            <?php if (!$avaliacaoExistente): ?>
              <a href="minhacasa.php?avaliar=<?= (int) $p['produto_id'] ?>#produto-<?= (int) $p['produto_id'] ?>" class="btn btn-ghost btn-sm">Avaliação</a>
            <?php endif; ?>
          </div>

          <?php if ($avaliacaoExistente): ?>
            <div class="ac-casa-avaliacao">
              <span class="cat-estrelas"><?= str_repeat('★', (int) $avaliacaoExistente['pontuacao']) . str_repeat('☆', 5 - (int) $avaliacaoExistente['pontuacao']) ?></span>
              <?php if (!empty($avaliacaoExistente['comentario'])): ?>
                <p>"<?= nl2br(htmlspecialchars($avaliacaoExistente['comentario'], ENT_QUOTES, 'UTF-8')) ?>"</p>
              <?php endif; ?>
            </div>
          <?php elseif ($avaliarId === (int) $p['produto_id']): ?>
            <?php if (!empty($errosAvaliacao)): ?>
              <div class="auth-alert auth-alert--err" role="alert" style="margin-top:12px">
                <div><ul><?php foreach ($errosAvaliacao as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
              </div>
            <?php endif; ?>
            <form class="auth-form" action="minhacasa.php" method="post" style="margin-top:12px">
              <input type="hidden" name="avaliar_produto" value="1">
              <input type="hidden" name="produto_id" value="<?= (int) $p['produto_id'] ?>">
              <div class="field">
                <label for="pontuacao-<?= (int) $p['produto_id'] ?>">Pontuação</label>
                <select id="pontuacao-<?= (int) $p['produto_id'] ?>" name="pontuacao" required>
                  <option value="">Seleciona...</option>
                  <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?= $i ?>"><?= str_repeat('★', $i) ?> (<?= $i ?>/5)</option>
                  <?php endfor; ?>
                </select>
              </div>
              <div class="field">
                <label for="comentario-<?= (int) $p['produto_id'] ?>">Comentário (opcional)</label>
                <textarea id="comentario-<?= (int) $p['produto_id'] ?>" name="comentario" rows="3"></textarea>
              </div>
              <button type="submit" class="btn btn-primary" style="width:100%">Enviar avaliação</button>
            </form>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($recomendacoes)): ?>
      <h2 class="enc-sec-title" style="margin-top:36px;font-size:1.1rem;">Podes também gostar de...</h2>
      <p style="color:var(--muted-fg);margin-bottom:16px;">Sugestões com base nos equipamentos que já tens em casa.</p>
      <div class="ac-casa-grid">
        <?php foreach ($recomendacoes as $rec): ?>
          <article class="ac-casa-card">
            <div class="ac-casa-media">
              <?php if (!empty($rec['foto'])): ?>
                <img src="<?= htmlspecialchars($rec['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($rec['nome'], ENT_QUOTES, 'UTF-8') ?>">
              <?php else: ?>
                <div class="ac-casa-noimg" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 15l5-5 4 4 3-3 6 6"/></svg></div>
              <?php endif; ?>
            </div>
            <div class="ac-casa-top">
              <div class="ac-casa-info">
                <span class="ac-casa-name"><?= htmlspecialchars($rec['nome'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="ac-casa-cat"><?= htmlspecialchars($rec['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
              </div>
            </div>
            <div class="ac-casa-actions">
              <a href="produto.php?id=<?= (int) $rec['id'] ?>" class="btn btn-primary btn-sm">Ver produto</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  <?php endif; ?>

  <?php if (!empty($fogoesDisponiveis)): ?>
    <section class="fv-section" aria-labelledby="fv-title">
      <h2 class="enc-sec-title" id="fv-title" style="margin-top:36px;font-size:1.1rem;">Visualize o seu fogão na sua cozinha</h2>
      <p style="color:var(--muted-fg);margin-bottom:16px;">Carrega uma foto da tua cozinha e escolhe um fogão do catálogo para ver como fica no teu espaço.</p>

      <div class="fv-grid">
        <div class="fv-panel">
          <div class="fv-step">
            <div class="fv-step-head"><span class="fv-step-num">1</span><span>Carregar foto</span></div>
            <label class="fv-upload" for="fvFotoInput">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 16V4M12 4 7 9M12 4l5 5"/><path d="M4 15v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/></svg>
              <span>Arraste a sua foto<br>ou clique para selecionar</span>
            </label>
            <input type="file" id="fvFotoInput" accept="image/png, image/jpeg, image/webp" hidden>
          </div>

          <div class="fv-step fv-step--disabled" id="fvStep2">
            <div class="fv-step-head"><span class="fv-step-num">2</span><span>Escolher fogão</span></div>
            <p class="fv-step-hint" id="fvStep2Hint">Carrega primeiro uma foto da tua cozinha.</p>
            <div class="fv-list" id="fvList" hidden>
              <?php foreach ($fogoesDisponiveis as $fg): ?>
                <button type="button" class="fv-list-item" data-id="<?= (int) $fg['id'] ?>" data-foto="<?= htmlspecialchars($fg['foto_recorte'] ?: $fg['foto'] ?? '', ENT_QUOTES, 'UTF-8') ?>" data-nome="<?= htmlspecialchars($fg['nome'], ENT_QUOTES, 'UTF-8') ?>">
                  <span class="fv-list-media">
                    <?php if (!empty($fg['foto_recorte']) || !empty($fg['foto'])): ?>
                      <img src="<?= htmlspecialchars($fg['foto_recorte'] ?: $fg['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <?php endif; ?>
                  </span>
                  <span class="fv-list-info">
                    <span class="fv-list-name"><?= htmlspecialchars($fg['nome'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="fv-list-cat"><?= htmlspecialchars($fg['modelo'] ?: $fg['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                  </span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                </button>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="fv-stage-wrap" id="fvStageWrap">
          <div class="fv-stage" id="fvStage">
            <div class="fv-stage-empty" id="fvStageEmpty">
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 15l5-5 4 4 3-3 6 6"/></svg>
              <span>Carrega uma foto da tua cozinha para começar</span>
            </div>
            <img id="fvStageBg" class="fv-stage-bg" alt="" hidden>
            <img id="fvStageFogao" class="fv-stage-fogao" alt="" hidden>
          </div>

          <div class="fv-stage-toolbar">
            <button type="button" class="fv-icon-btn" id="fvZoomOut" title="Diminuir">&minus;</button>
            <button type="button" class="fv-icon-btn" id="fvFullscreen" title="Ecrã inteiro">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3m11-5v3a2 2 0 0 1-2 2h-3"/></svg>
            </button>
            <button type="button" class="fv-icon-btn" id="fvZoomIn" title="Aumentar">+</button>
            <span class="fv-toolbar-spacer"></span>
            <button type="button" class="fv-icon-btn fv-icon-btn--text" id="fvAlterarFoto">Alterar foto</button>
            <button type="button" class="fv-icon-btn fv-icon-btn--text" id="fvGuardar" disabled>Guardar</button>
            <a href="produto.php" id="fvPedirOrcamento" class="btn btn-primary btn-sm">Comprar fogão</a>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
(function () {
  var toast = document.getElementById('energyToast');
  if (!toast) return;
  var closeBtn = document.getElementById('energyToastClose');
  var ctaBtn = document.getElementById('energyToastCta');
  var overlay = document.getElementById('energySavingsOverlay');
  var overlayClose = document.getElementById('energySavingsClose');
  var autoHideTimer;

  setTimeout(function () { toast.classList.add('energy-toast--show'); }, 350);

  function hide() {
    toast.classList.remove('energy-toast--show');
    toast.classList.add('energy-toast--hide');
    clearTimeout(autoHideTimer);
  }

  closeBtn.addEventListener('click', hide);
  autoHideTimer = setTimeout(hide, 12000);

  if (ctaBtn && overlay) {
    ctaBtn.addEventListener('click', function () {
      clearTimeout(autoHideTimer);
      overlay.classList.add('energy-savings-overlay--show');
    });
    function closeOverlay() {
      overlay.classList.remove('energy-savings-overlay--show');
    }
    overlayClose.addEventListener('click', closeOverlay);
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeOverlay();
    });
  }
})();
</script>

<script>
(function () {
  var fotoInput = document.getElementById('fvFotoInput');
  if (!fotoInput) return;

  var stageEmpty = document.getElementById('fvStageEmpty');
  var stageBg = document.getElementById('fvStageBg');
  var stageFogao = document.getElementById('fvStageFogao');
  var stageWrap = document.getElementById('fvStageWrap');
  var step2 = document.getElementById('fvStep2');
  var step2Hint = document.getElementById('fvStep2Hint');
  var list = document.getElementById('fvList');
  var zoomIn = document.getElementById('fvZoomIn');
  var zoomOut = document.getElementById('fvZoomOut');
  var fullscreenBtn = document.getElementById('fvFullscreen');
  var alterarFotoBtn = document.getElementById('fvAlterarFoto');
  var guardarBtn = document.getElementById('fvGuardar');
  var orcamentoLink = document.getElementById('fvPedirOrcamento');

  var scale = 1;
  var posX = 50, posY = 62;
  var selectedId = null;
  var dragging = false;

  function applyFogaoTransform() {
    stageFogao.style.left = posX + '%';
    stageFogao.style.top = posY + '%';
    stageFogao.style.transform = 'translate(-50%, -50%) scale(' + scale + ')';
  }

  fotoInput.addEventListener('change', function () {
    var file = fotoInput.files && fotoInput.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function (e) {
      stageBg.src = e.target.result;
      stageBg.hidden = false;
      stageEmpty.hidden = true;
      step2.classList.remove('fv-step--disabled');
      step2Hint.hidden = true;
      list.hidden = false;
      guardarBtn.disabled = !selectedId;
    };
    reader.readAsDataURL(file);
  });

  alterarFotoBtn.addEventListener('click', function () { fotoInput.click(); });

  list.addEventListener('click', function (e) {
    var item = e.target.closest('.fv-list-item');
    if (!item) return;
    Array.prototype.forEach.call(list.querySelectorAll('.fv-list-item'), function (el) {
      el.classList.remove('fv-list-item--active');
    });
    item.classList.add('fv-list-item--active');
    selectedId = item.dataset.id;
    if (item.dataset.foto) {
      stageFogao.src = item.dataset.foto;
      stageFogao.hidden = false;
      scale = 1;
      posX = 50; posY = 62;
      applyFogaoTransform();
    }
    orcamentoLink.href = 'produto.php?id=' + encodeURIComponent(selectedId);
    guardarBtn.disabled = stageBg.hidden;
  });

  zoomIn.addEventListener('click', function () {
    scale = Math.min(scale + 0.1, 2.2);
    applyFogaoTransform();
  });
  zoomOut.addEventListener('click', function () {
    scale = Math.max(scale - 0.1, 0.4);
    applyFogaoTransform();
  });

  fullscreenBtn.addEventListener('click', function () {
    stageWrap.classList.toggle('fv-stage-wrap--fullscreen');
  });

  stageFogao.addEventListener('mousedown', function (e) {
    dragging = true;
    e.preventDefault();
  });
  document.addEventListener('mousemove', function (e) {
    if (!dragging) return;
    var rect = stageBg.getBoundingClientRect();
    posX = Math.min(100, Math.max(0, ((e.clientX - rect.left) / rect.width) * 100));
    posY = Math.min(100, Math.max(0, ((e.clientY - rect.top) / rect.height) * 100));
    applyFogaoTransform();
  });
  document.addEventListener('mouseup', function () { dragging = false; });

  guardarBtn.addEventListener('click', function () {
    if (stageBg.hidden || stageFogao.hidden) return;
    var canvas = document.createElement('canvas');
    var w = stageBg.naturalWidth || 1200, h = stageBg.naturalHeight || 800;
    canvas.width = w;
    canvas.height = h;
    var ctx = canvas.getContext('2d');
    ctx.drawImage(stageBg, 0, 0, w, h);
    var fw = (stageFogao.naturalWidth || 300) * scale * (w / stageBg.clientWidth);
    var fh = (stageFogao.naturalHeight || 400) * scale * (h / stageBg.clientHeight);
    var fx = (posX / 100) * w - fw / 2;
    var fy = (posY / 100) * h - fh / 2;
    ctx.drawImage(stageFogao, fx, fy, fw, fh);
    var link = document.createElement('a');
    link.download = 'a-minha-cozinha-meireles.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
  });
})();
</script>

</body>
</html>
