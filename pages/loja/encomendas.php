<?php
require_once '../../includes/bll/lojaBLL.php';

if (!sessaoIniciada() || !ehTipo('responsavel')) {
    header('Location: ../login.php');
    exit;
}

$lojaId = obterLojaIdDoResponsavel(utilizadorId());
if ($lojaId === null) {
    header('Location: ../login.php');
    exit;
}

processarEntregasAutomaticas();

$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['encomenda_id'])) {
    $res = atualizarEstadoEncomendaDaLoja((int) $_POST['encomenda_id'], $lojaId, $_POST['estado'] ?? '');
    $msg = $res['sucesso'] ? ['ok', 'Estado da encomenda atualizado.'] : ['erro', implode(' ', $res['erros'])];
    $encomendaAbertaId = (int) $_POST['encomenda_id'];
} else {
    $encomendaAbertaId = (int) ($_GET['id'] ?? 0);
}

$encomendaAberta = $encomendaAbertaId > 0 ? obterDetalheEncomendaDaLoja($encomendaAbertaId, $lojaId) : null;

$filtroEstado = $_GET['estado'] ?? '';
$encomendas = obterEncomendasDaLoja($lojaId);
if ($filtroEstado !== '') {
    $encomendas = array_values(array_filter($encomendas, fn($e) => $e['estado'] === $filtroEstado));
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Encomendas da loja — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/encomendas.css">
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
    <h1>Encomendas da loja</h1>
    <p>Consulta as encomendas da tua loja e atualiza o estado de cada uma.</p>
  </div>

  <?php if ($msg): ?>
    <div class="auth-alert auth-alert--<?= $msg[0] === 'ok' ? 'ok' : 'err' ?>" role="status" style="margin-bottom:24px">
      <?= htmlspecialchars($msg[1], ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <form class="adm-filtros" method="get">
    <div class="field">
      <label for="estado">Estado</label>
      <select id="estado" name="estado" onchange="this.form.submit()">
        <option value="">Todos</option>
        <?php foreach (['processamento', 'pago', 'expedicao', 'transito', 'entregue', 'cancelada'] as $estado): ?>
          <option value="<?= $estado ?>" <?= $filtroEstado === $estado ? 'selected' : '' ?>><?= htmlspecialchars(rotuloEstadoEncomenda($estado), ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php if ($filtroEstado !== ''): ?>
      <div class="field">
        <label aria-hidden="true">&nbsp;</label>
        <a href="encomendas.php" class="btn btn-ghost btn-sm">Limpar filtro</a>
      </div>
    <?php endif; ?>
  </form>

  <?php if ($encomendaAberta): ?>
    <section class="enc-detalhe">
      <div class="enc-detalhe-head">
        <h2>Encomenda #<?= (int) $encomendaAberta['id'] ?></h2>
        <a href="encomendas.php" class="btn btn-ghost btn-sm">Fechar detalhe</a>
      </div>
      <p class="enc-detalhe-meta">
        Cliente: <strong><?= htmlspecialchars($encomendaAberta['consumidor_nome'], ENT_QUOTES, 'UTF-8') ?></strong>
        (<?= htmlspecialchars($encomendaAberta['consumidor_email'], ENT_QUOTES, 'UTF-8') ?>) ·
        Feita em <?= date('d/m/Y H:i', strtotime($encomendaAberta['data_de_criacao'])) ?> ·
        Total: <strong><?= number_format((float) $encomendaAberta['valor_total'], 2, ',', '.') ?> €</strong>
        <?php if (!empty($encomendaAberta['pagamento_estado'])): ?>
          · Pagamento: <strong><?= htmlspecialchars(ucfirst($encomendaAberta['pagamento_estado']), ENT_QUOTES, 'UTF-8') ?></strong>
        <?php endif; ?>
      </p>

      <h3 class="enc-sec-title">Estado da encomenda</h3>
      <div class="timeline" role="list" aria-label="Passos da encomenda">
        <?php foreach (obterTimelineEncomenda($encomendaAberta['estado']) as $passo): ?>
          <div class="tl-step tl-<?= $passo['situacao'] === 'cancelada' ? 'cancelada' : $passo['situacao'] ?>" role="listitem">
            <div class="tl-node<?= $passo['situacao'] === 'active' ? ' tl-pulse' : '' ?>" aria-hidden="true">
              <?php if ($passo['situacao'] === 'done'): ?>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>
              <?php elseif ($passo['situacao'] === 'cancelada'): ?>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M18 6 6 18M6 6l12 12"/></svg>
              <?php else: ?>
                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/></svg>
              <?php endif; ?>
            </div>
            <div class="tl-content">
              <div class="tl-step-name"><?= htmlspecialchars($passo['nome'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <form method="post" class="adm-filtros" style="margin-top:18px">
        <input type="hidden" name="encomenda_id" value="<?= (int) $encomendaAberta['id'] ?>">
        <div class="field">
          <label for="novo-estado">Alterar estado</label>
          <select id="novo-estado" name="estado">
            <?php foreach (['processamento', 'pago', 'expedicao', 'transito', 'entregue', 'cancelada'] as $estado): ?>
              <option value="<?= $estado ?>" <?= $encomendaAberta['estado'] === $estado ? 'selected' : '' ?>><?= htmlspecialchars(rotuloEstadoEncomenda($estado), ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label aria-hidden="true">&nbsp;</label>
          <button type="submit" class="btn btn-adm btn-sm">Guardar estado</button>
        </div>
      </form>

      <?php if (!empty($encomendaAberta['produtos'])): ?>
        <h3 class="enc-sec-title">Produtos</h3>
        <ul class="enc-linhas">
          <?php foreach ($encomendaAberta['produtos'] as $linha): ?>
            <li><?= htmlspecialchars($linha['produto_nome'], ENT_QUOTES, 'UTF-8') ?> &times; <?= (int) $linha['quantidade'] ?>
              — <?= number_format((float) $linha['preco_unitario'], 2, ',', '.') ?> €</li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (!empty($encomendaAberta['pecas'])): ?>
        <h3 class="enc-sec-title">Peças</h3>
        <ul class="enc-linhas">
          <?php foreach ($encomendaAberta['pecas'] as $linha): ?>
            <li><?= htmlspecialchars($linha['peca_nome'], ENT_QUOTES, 'UTF-8') ?> &times; <?= (int) $linha['quantidade'] ?>
              — <?= number_format((float) $linha['preco_unitario'], 2, ',', '.') ?> €</li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <?php if (empty($encomendas)): ?>

    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
      <h2>Sem encomendas</h2>
      <p>Ainda não existem encomendas para esta loja com este filtro.</p>
    </div>

  <?php else: ?>

    <div class="garantias-grid">
      <?php foreach ($encomendas as $e): ?>
        <article class="garantia-card is-ativa enc-card">
          <div class="garantia-body">
            <div class="garantia-top">
              <span class="garantia-cat">Encomenda #<?= (int) $e['id'] ?></span>
              <?php
                $coresEstado = [
                  'processamento' => 'badge-pend', 'pago' => 'badge-pend',
                  'expedicao' => 'badge-pend', 'transito' => 'badge-pend',
                  'entregue' => 'badge-on', 'cancelada' => 'badge-off',
                ];
              ?>
              <span class="badge <?= $coresEstado[$e['estado']] ?? 'badge-off' ?>"><?= htmlspecialchars(rotuloEstadoEncomenda($e['estado']), ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <h3><?= htmlspecialchars($e['consumidor_nome'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="garantia-modelo"><?= date('d/m/Y', strtotime($e['data_de_criacao'])) ?> · Total: <?= number_format((float) $e['valor_total'], 2, ',', '.') ?> €</p>

            <div class="garantia-acao enc-acoes">
              <a href="encomendas.php?id=<?= (int) $e['id'] ?>" class="btn-extender">Ver detalhes</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  <?php endif; ?>

</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

</body>
</html>
