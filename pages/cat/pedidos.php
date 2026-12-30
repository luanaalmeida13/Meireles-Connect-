<?php
require_once '../../includes/bll/catBLL.php';

if (!sessaoIniciada() || !ehTipo('cat')) {
    header('Location: ../login.php');
    exit;
}

$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar_estado'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $res = atualizarEstadoAssistenciaCat($id, utilizadorId(), $_POST['estado'] ?? '', $_POST['resumo'] ?? '');
    $erros   = $res['erros'];
    $sucesso = $res['sucesso'];
    if ($sucesso) {
        header('Location: pedidos.php?id=' . $id . '&ok=1');
        exit;
    }
}

$msg = isset($_GET['ok']) ? 'Pedido atualizado com sucesso.' : null;

$assistencias = obterAssistenciasDoCat(utilizadorId());
$idAberto = (int) ($_GET['id'] ?? 0);
$aberto = $idAberto > 0 ? obterAssistenciaDoCat($idAberto, utilizadorId()) : null;
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pedidos de assistência — Área CAT</title>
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

<?php include '../../includes/header.php'; ?>

<main class="garantias wrap">

  <?php if ($msg): ?>
    <div class="auth-alert auth-alert--ok" role="status" style="margin-bottom:24px"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <?php if (!empty($erros)): ?>
    <div class="auth-alert auth-alert--err" role="alert" style="margin-bottom:24px">
      <div><ul><?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
    </div>
  <?php endif; ?>

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Área CAT</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Pedidos de assistência</h1>
    <p>Pedidos de reparação e sinistro atribuídos a ti.</p>
  </div>

  <?php if ($aberto): ?>
    <section class="enc-detalhe">
      <div class="enc-detalhe-head">
        <h2>Pedido #<?= (int) $aberto['id'] ?></h2>
        <a href="pedidos.php" class="btn btn-ghost btn-sm">Fechar detalhe</a>
      </div>
      <p class="enc-detalhe-meta">
        Aberto em <?= date('d/m/Y H:i', strtotime($aberto['data_abertura'])) ?> ·
        Tipo: <strong><?= $aberto['tipo'] === 'sinistro' ? 'Análise de sinistro' : 'Reparação' ?></strong>
      </p>
      <p class="enc-detalhe-meta">Cliente: <strong><?= htmlspecialchars($aberto['consumidor_nome'] ?? '—', ENT_QUOTES, 'UTF-8') ?></strong>
        <?php if (!empty($aberto['consumidor_telefone'])): ?> · <?= htmlspecialchars($aberto['consumidor_telefone'], ENT_QUOTES, 'UTF-8') ?><?php endif; ?>
      </p>
      <p class="enc-detalhe-meta">Equipamento: <strong><?= htmlspecialchars($aberto['produto_nome'] ?? '—', ENT_QUOTES, 'UTF-8') ?></strong>
        <?php if (!empty($aberto['modelo'])): ?> (<?= htmlspecialchars($aberto['modelo'], ENT_QUOTES, 'UTF-8') ?>)<?php endif; ?>
      </p>

      <h3 class="enc-sec-title">Descrição do problema</h3>
      <p><?= nl2br(htmlspecialchars($aberto['descricao_problema'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
      <?php if (!empty($aberto['foto'])): ?>
        <img src="../../<?= htmlspecialchars($aberto['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Fotografia do problema" style="max-width:280px;border-radius:var(--radius-lg);margin-top:10px">
      <?php endif; ?>

      <h3 class="enc-sec-title">Alterar estado / resumo</h3>
      <form class="auth-form" action="pedidos.php" method="post">
        <input type="hidden" name="atualizar_estado" value="1">
        <input type="hidden" name="id" value="<?= (int) $aberto['id'] ?>">

        <div class="field">
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <?php foreach (['aberto', 'em_diagnostico', 'em_reparacao', 'concluido', 'fechado'] as $estado): ?>
              <option value="<?= $estado ?>" <?= $aberto['estado'] === $estado ? 'selected' : '' ?>><?= htmlspecialchars(rotuloEstadoAssistencia($estado), ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="resumo">Resumo da assistência prestada</label>
          <textarea id="resumo" name="resumo" rows="4" placeholder="Descreve o diagnóstico e/ou a reparação efetuada (obrigatório para concluir)."><?= htmlspecialchars($aberto['resumo'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">Guardar alterações</button>
      </form>

      <?php if ($aberto['avaliacao_pontuacao'] !== null): ?>
        <h3 class="enc-sec-title">Avaliação do cliente</h3>
        <p><span class="cat-estrelas"><?= str_repeat('★', (int) $aberto['avaliacao_pontuacao']) . str_repeat('☆', 5 - (int) $aberto['avaliacao_pontuacao']) ?></span></p>
        <?php if (!empty($aberto['avaliacao_comentario'])): ?>
          <p>"<?= nl2br(htmlspecialchars($aberto['avaliacao_comentario'], ENT_QUOTES, 'UTF-8')) ?>"</p>
        <?php endif; ?>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <?php if (empty($assistencias)): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
      <h2>Ainda não tens pedidos atribuídos</h2>
      <p>Quando te forem atribuídos pedidos de assistência, aparecem aqui.</p>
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
            <p class="garantia-modelo">Cliente: <?= htmlspecialchars($a['consumidor_nome'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
            <p class="garantia-modelo"><?= date('d/m/Y', strtotime($a['data_abertura'])) ?></p>

            <div class="garantia-acao">
              <a href="pedidos.php?id=<?= (int) $a['id'] ?>" class="btn-extender">Ver detalhes</a>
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
