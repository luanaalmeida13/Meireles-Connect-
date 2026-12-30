<?php
require_once '../includes/bll/encomendaBLL.php';
require_once '../includes/bll/pedidoAssistenciaBLL.php';
require_once '../includes/bll/garantiaBLL.php';
require_once '../includes/bll/utilizadorBLL.php';
require_once '../includes/bll/avaliacaoBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$perfil       = obterPerfilUtilizador(utilizadorId());
$encomendas   = obterEncomendasDoConsumidor(utilizadorId());
$assistencias = obterAssistenciasDoConsumidor(utilizadorId());
$produtosCasa = obterGarantiasDoConsumidor(utilizadorId());

$totalEncomendasAtivas = count(array_filter($encomendas, fn($e) => $e['pode_cancelar']));
$totalAssistAbertas    = count(array_filter($assistencias, fn($a) => !in_array($a['estado'], ['concluido', 'fechado'], true)));
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Área de cliente — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCliente.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="area-cliente wrap">

  <div class="ac-head">
    <span class="eyebrow"><span class="dot"></span>Área de cliente</span>
    <h1>Olá, <?= htmlspecialchars(explode(' ', utilizadorNome())[0], ENT_QUOTES, 'UTF-8') ?>.</h1>
    <p>Gere as tuas encomendas, garantias, assistências e perfil num só lugar.</p>
  </div>

  <!-- BLOCOS PRINCIPAIS --------------------------------------------------->
  <div class="ac-grid">

    <a href="encomendas.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg></div>
      <h3>As minhas encomendas</h3>
      <p>Histórico, estado e cancelamento de encomendas.</p>
      <?php if ($totalEncomendasAtivas > 0): ?><span class="ac-badge"><?= $totalEncomendasAtivas ?> ativa(s)</span><?php endif; ?>
    </a>

    <a href="garantias.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
      <h3>As minhas garantias</h3>
      <p>Consulta, regista, estende e ativa garantias.</p>
    </a>

    <a href="assistencia.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg></div>
      <h3>As minhas assistências</h3>
      <p>Histórico, pedidos de reparação e de sinistro.</p>
      <?php if ($totalAssistAbertas > 0): ?><span class="ac-badge"><?= $totalAssistAbertas ?> em curso</span><?php endif; ?>
    </a>

    <a href="perfil.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
      <h3>O meu perfil</h3>
      <p>Dados pessoais, foto e método de pagamento.</p>
    </a>

    <a href="subscricoes.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg></div>
      <h3>Subscrição de consumíveis</h3>
      <p>Adiciona, retira ou cancela a tua subscrição.</p>
    </a>

    <a href="sugestoes.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
      <h3>Sugestões</h3>
      <p>Sugere melhorias para o portal.</p>
    </a>

  </div>

  <!-- FERRAMENTAS INTELIGENTES -------------------------------------------->
  <div class="ac-sub-head"><h2>Ferramentas inteligentes</h2><p>A nossa IA e a nossa equipa ajuda a identificar e ativar mais rápido.</p></div>

  <div class="ac-grid ac-grid-ia">

    <a href="identificar_modelo.php" class="ac-card ac-card-ia">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg></div>
      <h3>Identificar modelo por foto</h3>
      <p>A IA reconhece o equipamento automaticamente.</p>
    </a>

    <a href="ativar_garantia_fatura.php" class="ac-card ac-card-ia">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></div>
      <h3>Ativar garantia por IA</h3>
      <p>Fotografa a fatura e a garantia ativa-se sozinha.</p>
    </a>

    <a href="identificar_peca.php" class="ac-card ac-card-ia">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></div>
      <h3>Identificar peça por foto</h3>
      <p>Pede a identificação de uma peça avariada.</p>
    </a>

  </div>

  <!-- A MINHA CASA ---------------------------------------------------------->
  <div class="ac-sub-head ac-sub-head-flex">
    <div>
      <h2>A minha casa</h2>
      <p>Todos os equipamentos Meireles registados em tua casa.</p>
    </div>
    <a href="minhacasa.php" class="btn btn-ghost btn-sm">Ver tudo</a>
  </div>

  <?php if (empty($produtosCasa)): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9.5 12 3l9 6.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
      <h2>Ainda não tens equipamentos registados</h2>
      <p>Regista uma garantia para os teres aqui listados.</p>
    </div>
  <?php else: ?>
    <div class="ac-casa-grid">
      <?php foreach ($produtosCasa as $p): ?>
        <?php $avaliacaoExistente = obterAvaliacaoProdutoDoConsumidor(utilizadorId(), (int) $p['produto_id']); ?>
        <article class="ac-casa-card">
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
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
