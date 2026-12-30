<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$erroAtribuicao = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'atribuir') {
    $catId = !empty($_POST['cat_id']) ? (int) $_POST['cat_id'] : null;
    $res = atribuirCatAssistencia((int) $_POST['id'], $catId);
    if ($res['sucesso']) {
        header('Location: assistencia.php?ok=1' . (isset($_GET['estado']) ? '&estado=' . urlencode($_GET['estado']) : ''));
        exit;
    }
    $erroAtribuicao = $res['erros'][0] ?? 'Não foi possível atribuir o CAT.';
}

$estadoFiltro = $_GET['estado'] ?? null;
$verId = isset($_GET['ver']) ? (int) $_GET['ver'] : null;

$pedidos = obterAssistenciasAdmin($estadoFiltro ? ['estado' => $estadoFiltro] : []);
$cats = adminDAL_listarCats();
$pedidoDetalhe = $verId ? adminDAL_obterAssistencia($verId) : null;

$rotulosEstado = [
    'aberto' => 'Aberto', 'em_diagnostico' => 'Em diagnóstico', 'em_reparacao' => 'Em reparação',
    'concluido' => 'Concluído', 'fechado' => 'Fechado',
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pedidos de assistência — Área Administrador</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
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
    <h1>Pedidos de assistência</h1>
    <p>Vê todos os pedidos, atribui a um CAT (apenas pedidos em estado "Aberto") e consulta o histórico completo.</p>
  </div>

  <?php if (isset($_GET['ok'])): ?><p class="adm-msg-ok">Atribuição atualizada com sucesso.</p><?php endif; ?>

  <?php if ($pedidoDetalhe): ?>
    <div class="adm-form-card" id="cardPedido">
      <h2>Pedido #<?= $pedidoDetalhe['id'] ?> — <?= htmlspecialchars($pedidoDetalhe['consumidor_nome'], ENT_QUOTES, 'UTF-8') ?></h2>
      <p><strong>Produto:</strong> <?= htmlspecialchars($pedidoDetalhe['produto_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
      <p><strong>Tipo:</strong> <?= $pedidoDetalhe['tipo'] === 'sinistro' ? 'Sinistro' : 'Reparação' ?></p>
      <p><strong>Descrição:</strong> <?= htmlspecialchars($pedidoDetalhe['descricao_problema'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
      <p><strong>Morada do cliente:</strong> <?= htmlspecialchars($pedidoDetalhe['consumidor_morada'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
      <p><strong>Morada do CAT:</strong> <?= htmlspecialchars($pedidoDetalhe['cat_morada'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
      <p><strong>Estado:</strong> <span class="badge badge-info"><?= $rotulosEstado[$pedidoDetalhe['estado']] ?? $pedidoDetalhe['estado'] ?></span></p>
      <p><strong>Aberto em:</strong> <?= htmlspecialchars($pedidoDetalhe['data_abertura'], ENT_QUOTES, 'UTF-8') ?></p>
      <?php if ($pedidoDetalhe['resumo']): ?><p><strong>Resumo:</strong> <?= htmlspecialchars($pedidoDetalhe['resumo'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
      <?php if ($pedidoDetalhe['avaliacao_pontuacao'] !== null): ?>
        <p><strong>Avaliação do cliente:</strong> <span class="cat-estrelas"><?= str_repeat('★', (int) $pedidoDetalhe['avaliacao_pontuacao']) . str_repeat('☆', 5 - (int) $pedidoDetalhe['avaliacao_pontuacao']) ?></span></p>
        <?php if (!empty($pedidoDetalhe['avaliacao_comentario'])): ?>
          <p>"<?= nl2br(htmlspecialchars($pedidoDetalhe['avaliacao_comentario'], ENT_QUOTES, 'UTF-8')) ?>"</p>
        <?php endif; ?>
      <?php endif; ?>

      <?php if ($erroAtribuicao): ?>
        <div class="auth-alert auth-alert--err" role="alert" style="margin-top:14px;"><div><?= htmlspecialchars($erroAtribuicao, ENT_QUOTES, 'UTF-8') ?></div></div>
      <?php endif; ?>

      <?php if ($pedidoDetalhe['estado'] === 'aberto'): ?>
        <form method="post" action="assistencia.php" style="margin-top:16px;">
          <input type="hidden" name="acao" value="atribuir">
          <input type="hidden" name="id" value="<?= $pedidoDetalhe['id'] ?>">
          <div class="adm-form-grid">
            <div class="field">
              <label>Atribuir a CAT</label>
              <select name="cat_id">
                <option value="">— Sem atribuição —</option>
                <?php foreach ($cats as $c): ?>
                  <option value="<?= $c['id'] ?>" <?= (int) $pedidoDetalhe['cat_id'] === $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nome'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="adm-form-actions">
            <button type="submit" class="btn btn-adm">Guardar atribuição</button>
            <a href="assistencia.php" class="btn btn-ghost">Voltar à lista</a>
          </div>
        </form>
      <?php else: ?>
        <p style="margin-top:16px;"><strong>CAT atribuído:</strong> <?= htmlspecialchars($pedidoDetalhe['cat_nome'] ?? '— Sem atribuição —', ENT_QUOTES, 'UTF-8') ?></p>
        <p class="cat-peca-data">A atribuição só pode ser alterada enquanto o pedido está no estado "Aberto".</p>
        <div class="adm-form-actions"><a href="assistencia.php" class="btn btn-ghost">Voltar à lista</a></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="adm-tabs">
    <a href="assistencia.php" class="adm-tab<?= !$estadoFiltro ? ' is-active' : '' ?>">Todos</a>
    <?php foreach ($rotulosEstado as $codigo => $rotulo): ?>
      <a href="assistencia.php?estado=<?= $codigo ?>" class="adm-tab<?= $estadoFiltro === $codigo ? ' is-active' : '' ?>"><?= $rotulo ?></a>
    <?php endforeach; ?>
  </div>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>ID</th><th>Cliente</th><th>Produto</th><th>CAT</th><th>Tipo</th><th>Estado</th><th>Aberto em</th><th>Ações</th></tr></thead>
      <tbody>
        <?php foreach ($pedidos as $p): ?>
        <tr>
          <td>#<?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['consumidor_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($p['produto_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($p['cat_nome'] ?? '— Sem atribuição —', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= $p['tipo'] === 'sinistro' ? 'Sinistro' : 'Reparação' ?></td>
          <td><span class="badge badge-info"><?= $rotulosEstado[$p['estado']] ?? $p['estado'] ?></span></td>
          <td><?= htmlspecialchars($p['data_abertura'], ENT_QUOTES, 'UTF-8') ?></td>
          <td class="adm-table-actions">
            <a class="adm-icon-link" title="<?= $p['estado'] === 'aberto' ? 'Ver/atribuir' : 'Ver detalhe' ?>" href="assistencia.php?ver=<?= $p['id'] ?><?= $estadoFiltro ? '&estado=' . $estadoFiltro : '' ?>#cardPedido">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($pedidos)): ?><tr><td colspan="8">Sem pedidos para mostrar.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
