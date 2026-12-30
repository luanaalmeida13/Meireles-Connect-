<?php
require_once '../includes/bll/pedidoAssistenciaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$erros = [];
$sucesso = false;
$errosAvaliacao = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['novo_pedido'])) {
    $res = criarPedidoAssistencia(utilizadorId(), $_POST, $_FILES['foto'] ?? null);
    $erros   = $res['erros'];
    $sucesso = $res['sucesso'];
    if ($sucesso) {
        header('Location: assistencia.php?pedido=ok');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avaliar_pedido'])) {
    $idPedidoAvaliar = (int) ($_POST['id'] ?? 0);
    $res = avaliarAssistencia(utilizadorId(), $idPedidoAvaliar, $_POST);
    if ($res['sucesso']) {
        header('Location: assistencia.php?id=' . $idPedidoAvaliar . '&avaliacao=ok');
        exit;
    }
    $errosAvaliacao = $res['erros'];
}

$msg = null;
if (isset($_GET['pedido']) && $_GET['pedido'] === 'ok') {
    $msg = ['ok', 'Pedido de assistência criado com sucesso.'];
}
if (isset($_GET['avaliacao']) && $_GET['avaliacao'] === 'ok') {
    $msg = ['ok', 'Avaliação registada com sucesso. Obrigado pelo teu feedback!'];
}

$mostrarFormulario = isset($_GET['novo']);
$produtoPreSelecionado = (int) ($_GET['produto_id'] ?? 0);

$produtos      = obterProdutosParaPedido(utilizadorId());
$assistencias  = obterAssistenciasDoConsumidor(utilizadorId());

$assistenciaAbertaId = (int) ($_GET['id'] ?? 0);
$assistenciaAberta    = $assistenciaAbertaId > 0 ? obterAssistencia($assistenciaAbertaId, utilizadorId()) : null;
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>As minhas assistências — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/login.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/assistencia.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="garantias wrap">

  <?php if ($msg): ?>
    <div class="auth-alert auth-alert--ok" role="status" style="margin-bottom:24px"><?= htmlspecialchars($msg[1], ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Pós-Venda</span>
      <a href="area_cliente.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>As minhas assistências</h1>
    <p>Acompanha os teus pedidos de reparação e de análise de sinistro.</p>
  </div>

  <div class="assist-acoes-topo">
    <a href="assistencia.php?novo=1" class="btn btn-primary">Novo pedido de assistência</a>
    <a href="sinistro.php" class="btn btn-ghost">Pedir análise de sinistro</a>
  </div>

  <?php if ($mostrarFormulario): ?>
    <section class="auth-card assist-form-card" id="formNovoPedido">
      <section class="auth-form-wrap" style="width:100%">
        <div class="auth-head">
          <h1>Novo pedido de assistência</h1>
          <p>Descreve o problema e, se possível, anexa uma fotografia.</p>
        </div>

        <?php if (!empty($erros)): ?>
          <div class="auth-alert auth-alert--err" role="alert">
            <div><ul><?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
          </div>
        <?php endif; ?>

        <form class="auth-form" action="assistencia.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="novo_pedido" value="1">
          <input type="hidden" name="tipo" value="reparacao">

          <div class="field">
            <label for="produto_id">Equipamento</label>
            <select id="produto_id" name="produto_id" required>
              <option value="">Seleciona o equipamento...</option>
              <?php foreach ($produtos as $p): ?>
                <option value="<?= (int) $p['id'] ?>" <?= $produtoPreSelecionado === (int) $p['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($p['modelo'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field">
            <label for="descricao_problema">Descrição do problema</label>
            <textarea id="descricao_problema" name="descricao_problema" rows="4" required placeholder="Explica o que está a acontecer com o equipamento..."></textarea>
          </div>

          <div class="field">
            <label for="foto">Fotografia (opcional)</label>
            <input id="foto" name="foto" type="file" accept="image/png, image/jpeg, image/webp">
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%">Enviar pedido</button>
        </form>
      </section>
    </section>
  <?php endif; ?>

  <?php if ($assistenciaAberta): ?>
    <section class="enc-detalhe">
      <div class="enc-detalhe-head">
        <h2>Pedido #<?= (int) $assistenciaAberta['id'] ?></h2>
        <a href="assistencia.php" class="btn btn-ghost btn-sm">Fechar detalhe</a>
      </div>
      <p class="enc-detalhe-meta">
        Aberto em <?= date('d/m/Y H:i', strtotime($assistenciaAberta['data_abertura'])) ?> ·
        Tipo: <strong><?= $assistenciaAberta['tipo'] === 'sinistro' ? 'Análise de sinistro' : 'Reparação' ?></strong>
      </p>
      <p class="enc-detalhe-meta">Equipamento: <strong><?= htmlspecialchars($assistenciaAberta['produto_nome'] ?? '—', ENT_QUOTES, 'UTF-8') ?></strong></p>

      <h3 class="enc-sec-title">Estado do pedido</h3>
      <div class="timeline" role="list" aria-label="Passos do pedido de assistência">
        <?php foreach (obterTimelineAssistencia($assistenciaAberta['estado']) as $passo): ?>
          <div class="tl-step tl-<?= $passo['situacao'] ?>" role="listitem">
            <div class="tl-node<?= $passo['situacao'] === 'active' ? ' tl-pulse' : '' ?>" aria-hidden="true">
              <?php if ($passo['situacao'] === 'done'): ?>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>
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

      <h3 class="enc-sec-title">Descrição</h3>
      <p><?= nl2br(htmlspecialchars($assistenciaAberta['descricao_problema'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
      <?php if (!empty($assistenciaAberta['resumo'])): ?>
        <h3 class="enc-sec-title">Resumo do técnico</h3>
        <p><?= nl2br(htmlspecialchars($assistenciaAberta['resumo'], ENT_QUOTES, 'UTF-8')) ?></p>
      <?php endif; ?>

      <?php if (in_array($assistenciaAberta['estado'], ['concluido', 'fechado'], true)): ?>
        <h3 class="enc-sec-title">A tua avaliação</h3>
        <?php if ($assistenciaAberta['avaliacao_pontuacao'] !== null): ?>
          <p><span class="cat-estrelas"><?= str_repeat('★', (int) $assistenciaAberta['avaliacao_pontuacao']) . str_repeat('☆', 5 - (int) $assistenciaAberta['avaliacao_pontuacao']) ?></span></p>
          <?php if (!empty($assistenciaAberta['avaliacao_comentario'])): ?>
            <p>"<?= nl2br(htmlspecialchars($assistenciaAberta['avaliacao_comentario'], ENT_QUOTES, 'UTF-8')) ?>"</p>
          <?php endif; ?>
        <?php else: ?>
          <?php if (!empty($errosAvaliacao)): ?>
            <div class="auth-alert auth-alert--err" role="alert">
              <div><ul><?php foreach ($errosAvaliacao as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
            </div>
          <?php endif; ?>
          <form class="auth-form" action="assistencia.php?id=<?= (int) $assistenciaAberta['id'] ?>" method="post">
            <input type="hidden" name="avaliar_pedido" value="1">
            <input type="hidden" name="id" value="<?= (int) $assistenciaAberta['id'] ?>">
            <div class="field">
              <label for="pontuacao">Pontuação</label>
              <select id="pontuacao" name="pontuacao" required>
                <option value="">Seleciona...</option>
                <?php for ($i = 5; $i >= 1; $i--): ?>
                  <option value="<?= $i ?>"><?= str_repeat('★', $i) ?> (<?= $i ?>/5)</option>
                <?php endfor; ?>
              </select>
            </div>
            <div class="field">
              <label for="comentario">Comentário (opcional)</label>
              <textarea id="comentario" name="comentario" rows="3" placeholder="Conta-nos como correu o atendimento..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Enviar avaliação</button>
          </form>
        <?php endif; ?>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <?php if (empty($assistencias)): ?>

    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
      <h2>Ainda não tens pedidos de assistência</h2>
      <p>Quando pedires uma reparação ou análise de sinistro, aparece aqui.</p>
    </div>

  <?php else: ?>

    <div class="garantias-grid">
      <?php foreach ($assistencias as $a): ?>
        <article class="garantia-card is-ativa">
          <div class="garantia-body">
            <div class="garantia-top">
              <span class="garantia-cat"><?= $a['tipo'] === 'sinistro' ? 'Sinistro' : 'Reparação' ?></span>
              <?php
                $coresAssist = [
                  'aberto' => 'badge-pend', 'em_diagnostico' => 'badge-pend',
                  'em_reparacao' => 'badge-pend', 'concluido' => 'badge-on', 'fechado' => 'badge-off',
                ];
              ?>
              <span class="badge <?= $coresAssist[$a['estado']] ?? 'badge-off' ?>"><?= htmlspecialchars(rotuloEstadoAssistencia($a['estado']), ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <h3><?= htmlspecialchars($a['produto_nome'] ?? 'Equipamento', ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="garantia-modelo"><?= date('d/m/Y', strtotime($a['data_abertura'])) ?></p>

            <div class="garantia-acao">
              <a href="assistencia.php?id=<?= (int) $a['id'] ?>" class="btn-extender">Ver detalhes</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
