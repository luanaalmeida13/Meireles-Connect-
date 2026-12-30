<?php
require_once '../includes/bll/encomendaBLL.php';
require_once '../includes/bll/lojaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

processarEntregasAutomaticas();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancelar_id'])) {
    $res = cancelarEncomenda(utilizadorId(), (int) $_POST['cancelar_id']);
    header('Location: encomendas.php?cancel=' . ($res['sucesso'] ? 'ok' : 'erro'));
    exit;
}

$msg = null;
if (isset($_GET['cancel'])) {
    $msg = $_GET['cancel'] === 'ok'
        ? ['ok', 'Encomenda cancelada com sucesso.']
        : ['erro', 'Não foi possível cancelar a encomenda.'];
}

$encomendaAbertaId = (int) ($_GET['id'] ?? 0);
$encomendaAberta    = $encomendaAbertaId > 0 ? obterDetalheEncomenda($encomendaAbertaId, utilizadorId()) : null;

$encomendas = obterEncomendasDoConsumidor(utilizadorId());
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>As minhas encomendas — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/encomendas.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="garantias wrap">

  <?php if ($msg): ?>
    <div class="auth-alert auth-alert--<?= $msg[0] === 'ok' ? 'ok' : 'err' ?>" role="status" style="margin-bottom:24px">
      <?= htmlspecialchars($msg[1], ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Pós-Venda</span>
      <a href="area_cliente.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>As minhas encomendas</h1>
    <p>Consulta o histórico, acompanha o estado e cancela encomendas que ainda não foram entregues.</p>
  </div>

  <?php if ($encomendaAberta): ?>
    <section class="enc-detalhe">
      <div class="enc-detalhe-head">
        <h2>Encomenda #<?= (int) $encomendaAberta['id'] ?></h2>
        <a href="encomendas.php" class="btn btn-ghost btn-sm">Fechar detalhe</a>
      </div>
      <p class="enc-detalhe-meta">
        Feita em <?= date('d/m/Y H:i', strtotime($encomendaAberta['data_de_criacao'])) ?> ·
        Total: <strong><?= number_format((float) $encomendaAberta['valor_total'], 2, ',', '.') ?> €</strong>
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

      <?php if (!empty($encomendaAberta['mapa_transito'])): ?>
        <?php $mapa = $encomendaAberta['mapa_transito']; ?>
        <h3 class="enc-sec-title">A caminho de ti</h3>
        <div class="enc-mapa-transito">
          <div id="mapa-encomenda" class="enc-mapa"
               data-loja-lat="<?= htmlspecialchars((string) $mapa['loja_lat'], ENT_QUOTES, 'UTF-8') ?>"
               data-loja-lng="<?= htmlspecialchars((string) $mapa['loja_lng'], ENT_QUOTES, 'UTF-8') ?>"
               data-cliente-lat="<?= htmlspecialchars((string) $mapa['cliente_lat'], ENT_QUOTES, 'UTF-8') ?>"
               data-cliente-lng="<?= htmlspecialchars((string) $mapa['cliente_lng'], ENT_QUOTES, 'UTF-8') ?>"
               data-inicio="<?= htmlspecialchars($mapa['inicio_iso'], ENT_QUOTES, 'UTF-8') ?>"
               data-chegada="<?= htmlspecialchars($mapa['chegada_iso'], ENT_QUOTES, 'UTF-8') ?>"></div>
          <p class="enc-mapa-info">
            A sair de <strong><?= htmlspecialchars($mapa['loja_nome'], ENT_QUOTES, 'UTF-8') ?></strong>
            · <?= number_format($mapa['distancia_km'], 1, ',', '.') ?> km
            · Chegada estimada: <strong id="enc-mapa-chegada">—</strong>
          </p>
          <p class="enc-mapa-contagem">Tempo estimado restante: <strong id="enc-mapa-contagem">—</strong></p>
        </div>
      <?php endif; ?>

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

      <?php if ($encomendaAberta['pode_cancelar']): ?>
        <form action="encomendas.php" method="post" class="enc-detalhe-acao">
          <input type="hidden" name="cancelar_id" value="<?= (int) $encomendaAberta['id'] ?>">
          <button type="submit" class="btn-cancelar">Cancelar esta encomenda</button>
        </form>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <?php if (empty($encomendas)): ?>

    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
      <h2>Ainda não tens encomendas</h2>
      <p>Quando fizeres uma compra, ela aparece aqui.</p>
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

            <h3><?= date('d/m/Y', strtotime($e['data_de_criacao'])) ?></h3>
            <p class="garantia-modelo">Total: <?= number_format((float) $e['valor_total'], 2, ',', '.') ?> €</p>

            <div class="garantia-acao enc-acoes">
              <a href="encomendas.php?id=<?= (int) $e['id'] ?>" class="btn-extender">Ver detalhes</a>
              <?php if ($e['pode_cancelar']): ?>
                <form action="encomendas.php" method="post">
                  <input type="hidden" name="cancelar_id" value="<?= (int) $e['id'] ?>">
                  <button type="submit" class="btn-cancelar">Cancelar</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php if (!empty($encomendaAberta['mapa_transito'])): ?>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="../JS/mapa-transito.js"></script>
<?php endif; ?>

</body>
</html>
