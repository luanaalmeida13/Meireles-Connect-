<?php
require_once '../../includes/bll/catBLL.php';

if (!sessaoIniciada() || !ehTipo('cat')) {
    header('Location: ../login.php');
    exit;
}

$perfil       = obterPerfilUtilizador(utilizadorId());
$assistencias = obterAssistenciasDoCat(utilizadorId());
$pedidosPeca  = obterPedidosIdentificacaoPecaParaCat();
$resumoAval   = obterResumoAvaliacoesDoCat(utilizadorId());

$totalAssistAbertas = count(array_filter($assistencias, fn($a) => !in_array($a['estado'], ['concluido', 'fechado'], true)));
$totalPecasPendentes = count(array_filter($pedidosPeca, fn($p) => $p['estado'] === 'pendente'));

$dadosDash = obterDashboardCat(utilizadorId());

$labelsMeses  = array_map('rotuloMes', array_column($dadosDash['porMes'], 'mes'));
$valoresMeses = array_map('intval', array_column($dadosDash['porMes'], 'total'));

$rotulosEstado = [
    'aberto' => 'Aberto', 'em_diagnostico' => 'Em diagnóstico', 'em_reparacao' => 'Em reparação',
    'concluido' => 'Concluído', 'fechado' => 'Fechado',
];
$labelsEstado  = array_map(fn($e) => $rotulosEstado[$e] ?? $e, array_column($dadosDash['porEstado'], 'estado'));
$valoresEstado = array_map('intval', array_column($dadosDash['porEstado'], 'total'));

$labelsCategorias  = array_column($dadosDash['categorias'], 'categoria');
$valoresCategorias = array_map('intval', array_column($dadosDash['categorias'], 'total'));

$labelsPecas  = array_column($dadosDash['pecas'], 'nome');
$valoresPecas = array_map('intval', array_column($dadosDash['pecas'], 'total'));
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Área CAT — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCliente.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="area-cliente wrap">

  <div class="ac-head">
    <span class="eyebrow"><span class="dot"></span>Área CAT</span>
    <h1>Olá, <?= htmlspecialchars(explode(' ', utilizadorNome())[0], ENT_QUOTES, 'UTF-8') ?>.</h1>
    <p>Gere os teus pedidos de assistência, identificações de peça, avaliações e perfil.</p>
  </div>

  <div class="ac-grid">

    <a href="pedidos.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg></div>
      <h3>Pedidos de assistência</h3>
      <p>Vê os pedidos atribuídos a ti, altera o estado e regista o resumo.</p>
      <?php if ($totalAssistAbertas > 0): ?><span class="ac-badge"><?= $totalAssistAbertas ?> em curso</span><?php endif; ?>
    </a>

    <a href="identificacao_pecas.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></div>
      <h3>Identificação de peças</h3>
      <p>Responde aos pedidos de identificação de peça de qualquer cliente.</p>
      <?php if ($totalPecasPendentes > 0): ?><span class="ac-badge"><?= $totalPecasPendentes ?> pendente(s)</span><?php endif; ?>
    </a>

    <a href="avaliacoes.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
      <h3>Avaliações</h3>
      <p>Consulta as avaliações dos clientes aos teus pedidos.</p>
      <?php if ((int) $resumoAval['total'] > 0): ?><span class="ac-badge"><?= number_format((float) $resumoAval['media'], 1) ?> ★</span><?php endif; ?>
    </a>

    <a href="perfil.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
      <h3>O meu perfil</h3>
      <p>Dados pessoais e foto.</p>
    </a>

  </div>

  <!-- DASHBOARDS ----------------------------------------------------------->
  <div class="ac-sub-head" id="dashboards">
    <h2>Dashboards</h2>
    <p>Estatísticas e gráficos interativos sobre o teu trabalho de assistência.</p>
  </div>

  <?php if (empty($dadosDash['porMes']) && empty($dadosDash['porEstado'])): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
      <h2>Ainda sem dados suficientes</h2>
      <p>Quando tiveres pedidos de assistência atribuídos, os gráficos aparecem aqui.</p>
    </div>
  <?php else: ?>
    <div class="cat-dash-grid">

      <div class="cat-dash-card">
        <h3>Assistências concluídas por mês</h3>
        <canvas id="graficoMes"></canvas>
      </div>

      <div class="cat-dash-card">
        <h3>Estado atual dos teus pedidos</h3>
        <canvas id="graficoEstado"></canvas>
      </div>

      <div class="cat-dash-card">
        <h3>Categorias de equipamento mais frequentes</h3>
        <canvas id="graficoCategorias"></canvas>
      </div>

      <div class="cat-dash-card">
        <h3>Peças que mais se estragam</h3>
        <canvas id="graficoPecas"></canvas>
      </div>

    </div>
  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<script>
const corPrimariaCat = '#0071BC';
const paletaCoresCat = ['#0071BC', '#7EC8F5', '#F59E0B', '#10B981', '#EF4444', '#8B5CF6'];

new Chart(document.getElementById('graficoMes'), {
  type: 'line',
  data: {
    labels: <?= json_encode($labelsMeses) ?>,
    datasets: [{
      label: 'Assistências concluídas',
      data: <?= json_encode($valoresMeses) ?>,
      borderColor: corPrimariaCat,
      backgroundColor: 'rgba(0,113,188,.15)',
      tension: .35,
      fill: true,
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('graficoEstado'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($labelsEstado) ?>,
    datasets: [{ data: <?= json_encode($valoresEstado) ?>, backgroundColor: paletaCoresCat }]
  },
  options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('graficoCategorias'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($labelsCategorias) ?>,
    datasets: [{ label: 'Pedidos', data: <?= json_encode($valoresCategorias) ?>, backgroundColor: corPrimariaCat, borderRadius: 6 }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('graficoPecas'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($labelsPecas) ?>,
    datasets: [{ label: 'Vezes identificada', data: <?= json_encode($valoresPecas) ?>, backgroundColor: '#F59E0B', borderRadius: 6 }]
  },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/graficoZoom.js"></script>
<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/dashboardCards.js"></script>

</body>
</html>
