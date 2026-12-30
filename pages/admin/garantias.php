<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'aprovar' || $acao === 'rejeitar') {
        validarProvaCompraGarantia((int) $_POST['id'], $acao === 'aprovar');
        header('Location: garantias.php?ok=1' . (isset($_GET['estado']) ? '&estado=' . urlencode($_GET['estado']) : ''));
        exit;
    }
}

$estadoFiltro = $_GET['estado'] ?? null;
$garantias = adminDAL_listarGarantias($estadoFiltro ? ['estado' => $estadoFiltro] : []);

$rotulosEstado = ['ativa' => 'Ativa', 'pedida' => 'Pendente de validação', 'expirada' => 'Expirada', 'rejeitada' => 'Rejeitada'];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de garantias — Área Administrador</title>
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
    <h1>Gestão de garantias</h1>
    <p>Acesso global a todas as garantias e validação de provas de compra submetidas pelos clientes.</p>
  </div>

  <?php if (isset($_GET['ok'])): ?><p class="adm-msg-ok">Garantia atualizada com sucesso.</p><?php endif; ?>

  <div class="adm-tabs">
    <a href="garantias.php" class="adm-tab<?= !$estadoFiltro ? ' is-active' : '' ?>">Todas</a>
    <?php foreach ($rotulosEstado as $codigo => $rotulo): ?>
      <a href="garantias.php?estado=<?= $codigo ?>" class="adm-tab<?= $estadoFiltro === $codigo ? ' is-active' : '' ?>"><?= $rotulo ?></a>
    <?php endforeach; ?>
  </div>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Cliente</th><th>Produto</th><th>Nº série</th><th>Período</th><th>Estado</th><th>Ações</th></tr></thead>
      <tbody>
        <?php foreach ($garantias as $g): ?>
        <tr>
          <td>#<?= $g['id'] ?> <?= htmlspecialchars($g['consumidor_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($g['produto_nome'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($g['numero_de_serie'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= date('d/m/Y', strtotime($g['data_inicio'])) ?> – <?= date('d/m/Y', strtotime($g['data_fim'])) ?></td>
          <td><span class="badge badge-info"><?= $rotulosEstado[$g['estado']] ?? $g['estado'] ?></span></td>
          <td class="adm-table-actions">
            <?php if (!empty($g['fatura'])): ?>
              <a href="../../<?= htmlspecialchars($g['fatura'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="adm-icon-link" title="Ver prova de compra">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
              </a>
            <?php endif; ?>
            <?php if ($g['estado'] === 'pedida'): ?>
              <form method="post" action="garantias.php" style="display:inline;">
                <input type="hidden" name="acao" value="aprovar"><input type="hidden" name="id" value="<?= $g['id'] ?>">
                <button type="submit" class="adm-icon-link" title="Aprovar"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></button>
              </form>
              <form method="post" action="garantias.php" style="display:inline;">
                <input type="hidden" name="acao" value="rejeitar"><input type="hidden" name="id" value="<?= $g['id'] ?>">
                <button type="submit" class="adm-icon-link" title="Rejeitar"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></button>
              </form>
            <?php endif; ?>
            <?php if (empty($g['fatura']) && $g['estado'] !== 'pedida'): ?>
              <span class="adm-table-actions-vazio">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($garantias)): ?><tr><td colspan="6">Sem garantias para mostrar.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
