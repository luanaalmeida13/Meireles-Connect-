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
$dias = (int) ($_GET['dias'] ?? 90);
if (!array_key_exists($dias, LOJA_PERIODOS)) {
    $dias = 90;
}

$dadosDash = obterDashboardLoja($lojaId, $dias);

$labelsMeses  = array_map('rotuloMesLoja', array_column($dadosDash['porMes'], 'mes'));
$valoresMeses = array_map('intval', array_column($dadosDash['porMes'], 'total'));

$labelsVendidos  = array_column($dadosDash['maisVendidos'], 'nome');
$valoresVendidos = array_map('intval', array_column($dadosDash['maisVendidos'], 'total'));

$rotulosEstadoAssist = ['aberto' => 'Aberto', 'em_diagnostico' => 'Em diagnóstico', 'em_reparacao' => 'Em reparação'];
$labelsAssist  = array_map(fn($e) => $rotulosEstadoAssist[$e] ?? $e, array_column($dadosDash['assistencias'], 'estado'));
$valoresAssist = array_map('intval', array_column($dadosDash['assistencias'], 'total'));

$labelsSatisfacao  = array_map(fn($p) => $p . ' ★', array_column($dadosDash['satisfacaoDist'], 'pontuacao'));
$valoresSatisfacao = array_map('intval', array_column($dadosDash['satisfacaoDist'], 'total'));

$satisfacaoMedia = (float) $dadosDash['satisfacao']['media'];
$satisfacaoTotal = (int) $dadosDash['satisfacao']['total'];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard da loja — Área Responsável de Loja</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaAdmin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="garantias wrap">

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Área Responsável de Loja</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Dashboard<?= $loja ? ' — ' . htmlspecialchars($loja['nome'], ENT_QUOTES, 'UTF-8') : '' ?></h1>
    <p>Estatísticas e gráficos interativos sobre a tua loja.</p>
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
  </form>

  <?php if (empty($dadosDash['porMes']) && empty($dadosDash['maisVendidos']) && empty($dadosDash['assistencias']) && $satisfacaoTotal === 0): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
      <h2>Ainda sem dados suficientes</h2>
      <p>Quando a tua loja tiver encomendas e pedidos de assistência neste período, os gráficos aparecem aqui.</p>
    </div>
  <?php else: ?>
    <div class="cat-dash-grid">

      <div class="cat-dash-card">
        <h3>Encomendas por mês</h3>
        <canvas id="graficoMeses"></canvas>
      </div>

      <div class="cat-dash-card">
        <h3>Produtos mais vendidos na loja</h3>
        <canvas id="graficoVendidos"></canvas>
      </div>

      <div class="cat-dash-card">
        <h3>Pedidos de assistência em curso</h3>
        <canvas id="graficoAssistencias"></canvas>
      </div>

      <div class="cat-dash-card">
        <h3>Satisfação dos clientes <?= $satisfacaoTotal > 0 ? '(média ' . number_format($satisfacaoMedia, 1) . ' ★, ' . $satisfacaoTotal . ' avaliações)' : '' ?></h3>
        <canvas id="graficoSatisfacao"></canvas>
      </div>

    </div>
  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<script>
const corPrimariaLoja = '#0071BC';
const paletaCoresLoja = ['#0071BC', '#7EC8F5', '#F59E0B', '#10B981', '#EF4444', '#8B5CF6'];

new Chart(document.getElementById('graficoMeses'), {
  type: 'line',
  data: {
    labels: <?= json_encode($labelsMeses) ?>,
    datasets: [{
      label: 'Encomendas',
      data: <?= json_encode($valoresMeses) ?>,
      borderColor: corPrimariaLoja,
      backgroundColor: 'rgba(0,113,188,.15)',
      tension: .35,
      fill: true,
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('graficoVendidos'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($labelsVendidos) ?>,
    datasets: [{ label: 'Unidades vendidas', data: <?= json_encode($valoresVendidos) ?>, backgroundColor: corPrimariaLoja, borderRadius: 6 }]
  },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('graficoAssistencias'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($labelsAssist) ?>,
    datasets: [{ data: <?= json_encode($valoresAssist) ?>, backgroundColor: paletaCoresLoja }]
  },
  options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('graficoSatisfacao'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($labelsSatisfacao) ?>,
    datasets: [{ label: 'Avaliações', data: <?= json_encode($valoresSatisfacao) ?>, backgroundColor: '#F59E0B', borderRadius: 6 }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/graficoZoom.js"></script>
<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/dashboardCards.js"></script>

</body>
</html>
