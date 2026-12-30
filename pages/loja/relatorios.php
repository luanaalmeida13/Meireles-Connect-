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

$loja = lojaDAL_obterLoja($lojaId);
$dias = (int) ($_GET['dias'] ?? 30);
if (!array_key_exists($dias, LOJA_PERIODOS)) {
    $dias = 30;
}

$relatorio = obterRelatorioLoja($lojaId, $dias);
$totalAssistencias = $relatorio['assistencias_abertas'] + $relatorio['assistencias_fechadas'];
$percFechadas = $totalAssistencias > 0 ? round($relatorio['assistencias_fechadas'] / $totalAssistencias * 100) : 0;
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Relatórios da loja — Área Responsável de Loja</title>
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
      <span class="eyebrow"><span class="dot"></span>Área Responsável de Loja</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Relatórios da loja<?= $loja ? ' — ' . htmlspecialchars($loja['nome'], ENT_QUOTES, 'UTF-8') : '' ?></h1>
    <p>Indicadores referentes apenas à tua loja. Não tens acesso a dados de outras lojas nem à visão global da empresa.</p>
  </div>

  <form class="adm-filtros" method="get">
    <div class="field">
      <label for="dias">Período</label>
      <select id="dias" name="dias" onchange="this.form.submit()">
        <?php foreach (LOJA_PERIODOS as $valor => $rotulo): ?>
          <option value="<?= $valor ?>" <?= $dias === $valor ? 'selected' : '' ?>><?= htmlspecialchars($rotulo, ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label aria-hidden="true">&nbsp;</label>
      <a href="relatorios_export.php?dias=<?= $dias ?>" class="btn btn-adm btn-sm">Exportar CSV</a>
    </div>
  </form>

  <div class="adm-kpis">
    <div class="adm-kpi">
      <div class="lbl">Volume de encomendas</div>
      <div class="val"><?= (int) $relatorio['total_encomendas'] ?></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Faturação</div>
      <div class="val"><?= number_format((float) $relatorio['total_faturado'], 2, ',', '.') ?> <small>€</small></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Ticket médio</div>
      <div class="val"><?= number_format((float) $relatorio['ticket_medio'], 2, ',', '.') ?> <small>€</small></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Assistências abertas</div>
      <div class="val"><?= (int) $relatorio['assistencias_abertas'] ?></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Assistências fechadas</div>
      <div class="val"><?= (int) $relatorio['assistencias_fechadas'] ?> <small>(<?= $percFechadas ?>%)</small></div>
    </div>
  </div>

</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

</body>
</html>
