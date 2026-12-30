<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$filtros = ['inicio' => $_GET['inicio'] ?? null, 'fim' => $_GET['fim'] ?? null];
$d = obterDashboardAdmin($filtros);

$labelsMeses  = array_map('rotuloMesAdmin', array_column($d['receita_por_mes'], 'mes'));
$valoresReceita = array_map('floatval', array_column($d['receita_por_mes'], 'total'));

$rotulosEstadoEnc = ['processamento' => 'Processamento', 'pago' => 'Pago', 'expedicao' => 'Expedição', 'transito' => 'Em trânsito', 'entregue' => 'Entregue', 'cancelada' => 'Cancelada'];
$labelsEstadoEnc  = array_map(fn($e) => $rotulosEstadoEnc[$e['estado']] ?? $e['estado'], $d['encomendas_estado']);
$valoresEstadoEnc = array_map('intval', array_column($d['encomendas_estado'], 'total'));

$labelsCategoria  = array_column($d['receita_categoria'], 'categoria');
$valoresCategoria = array_map('floatval', array_column($d['receita_categoria'], 'receita'));

$labelsGeo  = array_column($d['distribuicao_geo_clientes'], 'regiao');
$valoresGeo = array_map('intval', array_column($d['distribuicao_geo_clientes'], 'total'));

$labelsMesesAssist = array_map('rotuloMesAdmin', array_column($d['assistencias_mes'], 'mes'));
$abertosMes  = array_map('intval', array_column($d['assistencias_mes'], 'abertos'));
$fechadosMes = array_map('intval', array_column($d['assistencias_mes'], 'fechados'));

$labelsCat  = array_column($d['tempo_resolucao_cat'], 'cat_nome');
$valoresCat = array_map(fn($t) => round((float) $t['horas_media'], 1), $d['tempo_resolucao_cat']);

$labelsPecas  = array_column($d['top_pecas'], 'nome');
$valoresPecas = array_map('intval', array_column($d['top_pecas'], 'total'));

$rupturaPecas    = $d['rutura_stock']['pecas'];
$rupturaProdutos = $d['rutura_stock']['produtos'];
$pctRupturaPecas    = $rupturaPecas['total'] > 0 ? round(100 * $rupturaPecas['rutura'] / $rupturaPecas['total'], 1) : 0;
$pctRupturaProdutos = $rupturaProdutos['total'] > 0 ? round(100 * $rupturaProdutos['rutura'] / $rupturaProdutos['total'], 1) : 0;

function setaVariacao(?float $v, string $rotuloPeriodoAnterior): string {
    if ($v === null) return '';
    $classe = $v >= 0 ? 'up' : 'down';
    return '<span class="delta ' . $classe . '">' . ($v >= 0 ? '▲' : '▼') . ' ' . abs($v) . '% vs ' . htmlspecialchars($rotuloPeriodoAnterior, ENT_QUOTES, 'UTF-8') . '</span>';
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard operacional — Área Administrador</title>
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
      <span class="eyebrow"><span class="dot"></span>Área Administrador</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Dashboard operacional</h1>
    <p>Visão global da plataforma, com filtragem temporal e comparação entre períodos.</p>
  </div>

  <form class="adm-filtros" method="get" action="dashboard.php">
    <div class="field"><label>De</label><input type="date" name="inicio" value="<?= htmlspecialchars($d['inicio'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div class="field"><label>Até</label><input type="date" name="fim" value="<?= htmlspecialchars($d['fim'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div class="field"><label aria-hidden="true">&nbsp;</label><button type="submit" class="btn btn-adm">Aplicar filtro</button></div>
  </form>

  <div class="adm-kpis">
    <div class="adm-kpi">
      <div class="lbl">Receita no período</div>
      <div class="val"><?= number_format((float) $d['resumo']['receita'], 2, ',', '.') ?> €</div>
      <?= setaVariacao($d['variacao_receita'], $d['rotulo_periodo_anterior']) ?>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Encomendas</div>
      <div class="val"><?= (int) $d['resumo']['total'] ?></div>
      <?= setaVariacao($d['variacao_encomendas'], $d['rotulo_periodo_anterior']) ?>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Ticket médio</div>
      <div class="val"><?= number_format((float) $d['resumo']['ticket_medio'], 2, ',', '.') ?> €</div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Tempo médio compra → garantia ativa</div>
      <div class="val"><?= $d['tempo_ativacao_garantia']['dias_media'] !== null ? round((float) $d['tempo_ativacao_garantia']['dias_media'], 1) . ' <small>dias</small>' : '—' ?></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Rutura de stock — peças</div>
      <div class="val"><?= $pctRupturaPecas ?><small>%</small></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Rutura de stock — produtos</div>
      <div class="val"><?= $pctRupturaProdutos ?><small>%</small></div>
    </div>
  </div>

  <?php if ((int) $d['resumo']['total'] === 0): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
      <h2>Não há dados suficientes</h2>
      <p>Não existem encomendas neste período para gerar os gráficos. Tenta alargar o intervalo de datas.</p>
    </div>
  <?php else: ?>
    <div class="cat-dash-grid">
      <div class="cat-dash-card"><h3>Receita por mês</h3><canvas id="grReceita"></canvas></div>
      <div class="cat-dash-card"><h3>Encomendas por estado</h3><canvas id="grEstadoEnc"></canvas></div>
      <div class="cat-dash-card"><h3>Receita por categoria de produto</h3><canvas id="grCategoria"></canvas></div>
      <div class="cat-dash-card"><h3>Distribuição geográfica de clientes</h3><canvas id="grGeo"></canvas></div>
      <div class="cat-dash-card"><h3>Pedidos abertos vs fechados por mês</h3><canvas id="grAssistMes"></canvas></div>
      <div class="cat-dash-card"><h3>Tempo médio de resolução por CAT (horas)</h3><canvas id="grTempoCat"></canvas></div>
      <div class="cat-dash-card"><h3>Top peças mais encomendadas</h3><canvas id="grPecas"></canvas></div>
    </div>
  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<?php if ((int) $d['resumo']['total'] > 0): ?>
<script>
const corAdm = '#0071BC';
const paletaAdm = ['#0071BC', '#7EC8F5', '#F59E0B', '#10B981', '#EF4444', '#0EA5E9'];

new Chart(document.getElementById('grReceita'), {
  type: 'line',
  data: { labels: <?= json_encode($labelsMeses) ?>, datasets: [{ label: 'Receita (€)', data: <?= json_encode($valoresReceita) ?>, borderColor: corAdm, backgroundColor: 'rgba(0,113,188,.15)', tension: .35, fill: true }] },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('grEstadoEnc'), {
  type: 'doughnut',
  data: { labels: <?= json_encode($labelsEstadoEnc) ?>, datasets: [{ data: <?= json_encode($valoresEstadoEnc) ?>, backgroundColor: paletaAdm }] },
  options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('grCategoria'), {
  type: 'bar',
  data: { labels: <?= json_encode($labelsCategoria) ?>, datasets: [{ label: 'Receita (€)', data: <?= json_encode($valoresCategoria) ?>, backgroundColor: corAdm, borderRadius: 6 }] },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('grGeo'), {
  type: 'bar',
  data: { labels: <?= json_encode($labelsGeo) ?>, datasets: [{ label: 'Clientes', data: <?= json_encode($valoresGeo) ?>, backgroundColor: '#0EA5E9', borderRadius: 6 }] },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('grAssistMes'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($labelsMesesAssist) ?>,
    datasets: [
      { label: 'Abertos', data: <?= json_encode($abertosMes) ?>, backgroundColor: '#F59E0B', borderRadius: 6 },
      { label: 'Fechados', data: <?= json_encode($fechadosMes) ?>, backgroundColor: '#10B981', borderRadius: 6 },
    ]
  },
  options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('grTempoCat'), {
  type: 'bar',
  data: { labels: <?= json_encode($labelsCat) ?>, datasets: [{ label: 'Horas média', data: <?= json_encode($valoresCat) ?>, backgroundColor: '#EF4444', borderRadius: 6 }] },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
});

new Chart(document.getElementById('grPecas'), {
  type: 'bar',
  data: { labels: <?= json_encode($labelsPecas) ?>, datasets: [{ label: 'Unidades encomendadas', data: <?= json_encode($valoresPecas) ?>, backgroundColor: '#7EC8F5', borderRadius: 6 }] },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>
<?php endif; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/graficoZoom.js"></script>
<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/dashboardCards.js"></script>

</body>
</html>
