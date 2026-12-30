<?php
require_once '../includes/bll/garantiaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$garantias = obterGarantiasDoConsumidor(utilizadorId());

$msgExt = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancelar_id'])) {
        $res = cancelarExtensaoGarantia(utilizadorId(), (int) $_POST['cancelar_id']);
        header('Location: garantias.php?ext=' . ($res['sucesso'] ? 'cancelada' : 'erro'));
        exit;
    }
}
if (isset($_GET['ext'])) {
    switch ($_GET['ext']) {
        case 'ok':        $msgExt = ['ok',  'Pedido de extensão enviado com sucesso.']; break;
        case 'cancelada': $msgExt = ['ok',  'Pedido de extensão cancelado.']; break;
        default:          $msgExt = ['erro','Não foi possível processar o pedido.'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>As minhas garantias — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="garantias wrap">

<?php if ($msgExt): ?>
  <div class="auth-alert auth-alert--<?= $msgExt[0] === 'ok' ? 'ok' : 'err' ?>" role="status" style="margin-bottom:24px">
    <?= htmlspecialchars($msgExt[1], ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Pós-Venda</span>
      <div class="garantias-head-acoes">
        <a href="area_cliente.php" class="btn-registar-garantia">Voltar ao menu</a>
        <a href="registar_garantia.php" class="btn-registar-garantia">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
          Registar garantia
        </a>
      </div>
    </div>
    <h1>As minhas garantias</h1>
    <p>Consulta o estado de cobertura de cada um dos teus eletrodomésticos.</p>
  </div>

  <?php if (empty($garantias)): ?>

    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <h2>Ainda não tens garantias registadas</h2>
      <p>Quando registares um produto Meireles, a garantia aparece aqui.</p>
    </div>

  <?php else: ?>

    <div class="garantias-grid">
      <?php foreach ($garantias as $g): ?>
        <article class="garantia-card <?= $g['estado_garantia_bd'] === 'expirada' ? 'is-expirada' : 'is-ativa' ?>">

          <div class="garantia-media">
            <?php if (!empty($g['produto_foto'])): ?>
              <img src="<?= htmlspecialchars($g['produto_foto'], ENT_QUOTES, 'UTF-8') ?>"
                   alt="<?= htmlspecialchars($g['produto_nome'], ENT_QUOTES, 'UTF-8') ?>">
            <?php else: ?>
              <div class="garantia-noimg" aria-hidden="true">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 15l5-5 4 4 3-3 6 6"/></svg>
              </div>
            <?php endif; ?>
          </div>

          <div class="garantia-body">
            <div class="garantia-top">
              <span class="garantia-cat"><?= htmlspecialchars($g['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                          <?php
              $estados = [
                'ativa'     => ['Ativa',     'badge-on'],
                'pedida'    => ['Pedida',    'badge-pend'],
                'expirada'  => ['Expirada',  'badge-off'],
                'rejeitada' => ['Rejeitada', 'badge-rej'],
              ];
              $e = $estados[$g['estado_garantia_bd']] ?? [ucfirst($g['estado_garantia_bd']), 'badge-off'];
            ?>
            <span class="badge <?= $e[1] ?>"><?= htmlspecialchars($e[0], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

            <h3><?= htmlspecialchars($g['produto_nome'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="garantia-modelo">
              <?= htmlspecialchars($g['marca'], ENT_QUOTES, 'UTF-8') ?> ·
              Modelo <?= htmlspecialchars($g['modelo'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <dl class="garantia-info">
              <div>
                <dt>Nº de série</dt>
                <dd class="mono"><?= htmlspecialchars($g['numero_de_serie'], ENT_QUOTES, 'UTF-8') ?></dd>
              </div>
              <div>
                <dt>Eficiência</dt>
                <dd><?= htmlspecialchars($g['eficiencia_energetica'] ?? '—', ENT_QUOTES, 'UTF-8') ?></dd>
              </div>
              <div>
                <dt>Início</dt>
                <dd><?= date('d/m/Y', strtotime($g['data_inicio'])) ?></dd>
              </div>
              <div>
                <dt>Fim</dt>
                <dd><?= date('d/m/Y', strtotime($g['data_fim'])) ?></dd>
              </div>
            </dl>

            <div class="garantia-foot">
              <span class="garantia-ext"><?= htmlspecialchars(rotuloExtensao($g['estado_extensao']), ENT_QUOTES, 'UTF-8') ?></span>
              <?php if ($g['estado_garantia_bd'] === 'ativa'): ?>
                <span class="garantia-rest"><?= $g['dias_restantes'] ?> dias restantes</span>
              <?php endif; ?>
            </div>

            <?php if ($g['estado_extensao'] === 'sem_extensao'): ?>
            <div class="garantia-acao">
              <a href="extender_garantia.php?id=<?= (int) $g['garantia_id'] ?>" class="btn-extender">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
                Pedir extensão
              </a>
            </div>
          <?php elseif ($g['estado_extensao'] === 'pedida'): ?>
            <form action="garantias.php" method="post" class="garantia-acao">
              <input type="hidden" name="cancelar_id" value="<?= (int) $g['garantia_id'] ?>">
              <button type="submit" class="btn-cancelar">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                Cancelar pedido
              </button>
            </form>
          <?php endif; ?>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

  <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>