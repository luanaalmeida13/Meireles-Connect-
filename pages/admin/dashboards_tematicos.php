<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$temas = [
    'financeiro' => 'Área financeira',
    'ceo'        => 'Área CEO',
    'operacoes'  => 'Operações de loja',
    'marketing'  => 'Marketing & Clientes',
];

$tema = $_GET['tema'] ?? 'financeiro';
if (!isset($temas[$tema])) {
    $tema = 'financeiro';
}

$filtros = ['inicio' => $_GET['inicio'] ?? null, 'fim' => $_GET['fim'] ?? null];
$d = obterDashboardTematico($tema, $filtros);

$rotulosEstadoCarrinho = ['ativo' => 'Ativo', 'convertido' => 'Convertido em encomenda', 'abandonado' => 'Abandonado'];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboards temáticos — Área Administrador</title>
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
    <h1>Dashboards temáticos</h1>
    <p>Seleciona a área de interesse para ver os indicadores relevantes.</p>
  </div>

  <div class="adm-tabs">
    <?php foreach ($temas as $codigo => $nome): ?>
      <a href="dashboards_tematicos.php?tema=<?= $codigo ?>&inicio=<?= htmlspecialchars($d['inicio']) ?>&fim=<?= htmlspecialchars($d['fim']) ?>" class="adm-tab<?= $tema === $codigo ? ' is-active' : '' ?>"><?= $nome ?></a>
    <?php endforeach; ?>
  </div>

  <form class="adm-filtros" method="get" action="dashboards_tematicos.php">
    <input type="hidden" name="tema" value="<?= $tema ?>">
    <div class="field"><label>De</label><input type="date" name="inicio" value="<?= htmlspecialchars($d['inicio'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div class="field"><label>Até</label><input type="date" name="fim" value="<?= htmlspecialchars($d['fim'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div class="field"><label aria-hidden="true">&nbsp;</label><button type="submit" class="btn btn-adm">Aplicar filtro</button></div>
  </form>

  <?php if ($tema === 'financeiro'): ?>
    <?php
      $labelsMeses = array_map('rotuloMesAdmin', array_column($d['receita_mes'], 'mes'));
      $valoresReceita = array_map('floatval', array_column($d['receita_mes'], 'total'));
      $labelsCanal = array_column($d['receita_canal'], 'canal');
      $valoresCanal = array_map('floatval', array_column($d['receita_canal'], 'receita'));

      $mesesVendas = array_values(array_unique(array_column($d['vendas_categoria_mes'], 'mes')));
      sort($mesesVendas);
      $categoriasVendas = array_values(array_unique(array_column($d['vendas_categoria_mes'], 'categoria')));
      $mapaVendas = [];
      foreach ($d['vendas_categoria_mes'] as $linha) {
          $mapaVendas[$linha['categoria']][$linha['mes']] = (int) $linha['total'];
      }
      $coresCategorias = ['#0071BC', '#7EC8F5', '#F59E0B', '#10B981', '#EF4444', '#8B5CF6', '#0EA5E9'];
      $datasetsVendasCategoria = [];
      foreach ($categoriasVendas as $i => $cat) {
          $datasetsVendasCategoria[] = [
              'label' => $cat,
              'data' => array_map(fn($m) => $mapaVendas[$cat][$m] ?? 0, $mesesVendas),
              'backgroundColor' => $coresCategorias[$i % count($coresCategorias)],
          ];
      }
    ?>
    <div class="adm-kpis">
      <div class="adm-kpi"><div class="lbl">Receita total</div><div class="val"><?= number_format((float) $d['resumo']['receita'], 2, ',', '.') ?> €</div></div>
      <div class="adm-kpi"><div class="lbl">Ticket médio</div><div class="val"><?= number_format((float) $d['resumo']['ticket_medio'], 2, ',', '.') ?> €</div></div>
      <div class="adm-kpi"><div class="lbl">Extensões de garantia vendidas</div><div class="val"><?= (int) $d['extensoes']['total'] ?></div></div>
      <div class="adm-kpi"><div class="lbl">Receita de extensões</div><div class="val"><?= number_format((float) $d['extensoes']['receita'], 2, ',', '.') ?> €</div></div>
    </div>
    <?php if (empty($d['receita_mes']) && empty($d['receita_canal'])): ?>
      <div class="garantias-vazio">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
        <h2>Não há dados suficientes</h2>
        <p>Não existem dados financeiros neste período para gerar os gráficos.</p>
      </div>
    <?php else: ?>
      <div class="cat-dash-grid">
        <div class="cat-dash-card"><h3>Evolução mensal de receita</h3><canvas id="grFinMes"></canvas></div>
        <div class="cat-dash-card"><h3>Receita por método de pagamento</h3><canvas id="grFinCanal"></canvas></div>
        <?php if (!empty($d['vendas_categoria_mes'])): ?>
        <div class="cat-dash-card"><h3>Vendas por categoria de produto e mês</h3><canvas id="grFinCategoriaMes"></canvas></div>
        <?php endif; ?>
      </div>
      <script>
        new Chart(document.getElementById('grFinMes'), { type: 'line', data: { labels: <?= json_encode($labelsMeses) ?>, datasets: [{ label: 'Receita (€)', data: <?= json_encode($valoresReceita) ?>, borderColor: '#0071BC', backgroundColor: 'rgba(0,113,188,.15)', tension: .35, fill: true }] }, options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } } });
        new Chart(document.getElementById('grFinCanal'), { type: 'doughnut', data: { labels: <?= json_encode($labelsCanal) ?>, datasets: [{ data: <?= json_encode($valoresCanal) ?>, backgroundColor: ['#0071BC','#7EC8F5','#F59E0B','#10B981'] }] }, options: { responsive: true, plugins: { legend: { position: 'bottom' } } } });
        <?php if (!empty($d['vendas_categoria_mes'])): ?>
        new Chart(document.getElementById('grFinCategoriaMes'), { type: 'bar', data: { labels: <?= json_encode($mesesVendas) ?>, datasets: <?= json_encode($datasetsVendasCategoria) ?> }, options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } } } });
        <?php endif; ?>
      </script>
    <?php endif; ?>

  <?php elseif ($tema === 'ceo'): ?>
    <?php
      $labelsProdutos = array_column($d['top_produtos'], 'nome');
      $valoresProdutos = array_map('floatval', array_column($d['top_produtos'], 'receita'));
      $labelsLoja = array_column($d['receita_loja'], 'loja');
      $valoresLoja = array_map('floatval', array_column($d['receita_loja'], 'receita'));
      $taxaAssist = $d['pedidos_por_encomenda']['encomendas'] > 0
        ? round(100 * $d['pedidos_por_encomenda']['assistencias'] / $d['pedidos_por_encomenda']['encomendas'], 1) : 0;
    ?>
    <div class="adm-kpis">
      <div class="adm-kpi">
        <div class="lbl">Receita total</div>
        <div class="val"><?= number_format((float) $d['resumo']['receita'], 2, ',', '.') ?> €</div>
        <?php if ($d['variacao_receita'] !== null): ?>
          <div class="delta <?= $d['variacao_receita'] >= 0 ? 'up' : 'down' ?>"><?= $d['variacao_receita'] >= 0 ? '▲' : '▼' ?> <?= abs($d['variacao_receita']) ?>% vs <?= htmlspecialchars($d['rotulo_periodo_anterior'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
      </div>
      <div class="adm-kpi"><div class="lbl">Encomendas totais</div><div class="val"><?= (int) $d['resumo']['total'] ?></div></div>
      <div class="adm-kpi"><div class="lbl">Pedidos de assistência / encomenda</div><div class="val"><?= $taxaAssist ?><small>%</small></div></div>
    </div>
    <?php if (empty($d['top_produtos']) && empty($d['receita_loja'])): ?>
      <div class="garantias-vazio">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
        <h2>Não há dados suficientes</h2>
        <p>Não existem dados neste período para gerar os gráficos.</p>
      </div>
    <?php else: ?>
      <div class="cat-dash-grid">
        <div class="cat-dash-card"><h3>Top 5 produtos por receita</h3><canvas id="grCeoProdutos"></canvas></div>
        <div class="cat-dash-card"><h3>Receita por loja</h3><canvas id="grCeoLoja"></canvas></div>
      </div>
      <script>
        new Chart(document.getElementById('grCeoProdutos'), { type: 'bar', data: { labels: <?= json_encode($labelsProdutos) ?>, datasets: [{ label: 'Receita (€)', data: <?= json_encode($valoresProdutos) ?>, backgroundColor: '#0071BC', borderRadius: 6 }] }, options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } } });
        new Chart(document.getElementById('grCeoLoja'), { type: 'pie', data: { labels: <?= json_encode($labelsLoja) ?>, datasets: [{ data: <?= json_encode($valoresLoja) ?>, backgroundColor: ['#0071BC','#7EC8F5','#F59E0B','#10B981','#0EA5E9'] }] }, options: { responsive: true, plugins: { legend: { position: 'bottom' } } } });
      </script>
    <?php endif; ?>

  <?php elseif ($tema === 'operacoes'): ?>
    <?php
      $labelsLoja = array_column($d['encomendas_loja'], 'loja');
      $valoresLoja = array_map('intval', array_column($d['encomendas_loja'], 'total'));
      $labelsCat = array_column($d['tempo_resolucao_cat'], 'cat_nome');
      $valoresCat = array_map(fn($t) => round((float) $t['horas_media'], 1), $d['tempo_resolucao_cat']);
      $rupturaPecas = $d['rutura_stock']['pecas']; $rupturaProdutos = $d['rutura_stock']['produtos'];
      $pctP = $rupturaPecas['total'] > 0 ? round(100 * $rupturaPecas['rutura'] / $rupturaPecas['total'], 1) : 0;
      $pctPr = $rupturaProdutos['total'] > 0 ? round(100 * $rupturaProdutos['rutura'] / $rupturaProdutos['total'], 1) : 0;

      $rotulosTipoAssist = ['reparacao' => 'Reparação', 'sinistro' => 'Sinistro'];
      $categoriasAssist = array_values(array_unique(array_column($d['assistencia_tipo_categoria'], 'categoria')));
      $tiposAssist = array_values(array_unique(array_column($d['assistencia_tipo_categoria'], 'tipo')));
      $mapaAssist = [];
      foreach ($d['assistencia_tipo_categoria'] as $linha) {
          $mapaAssist[$linha['tipo']][$linha['categoria']] = (int) $linha['total'];
      }
      $coresTipoAssist = ['reparacao' => '#0EA5E9', 'sinistro' => '#EF4444'];
      $datasetsAssistCategoria = [];
      foreach ($tiposAssist as $tipo) {
          $datasetsAssistCategoria[] = [
              'label' => $rotulosTipoAssist[$tipo] ?? $tipo,
              'data' => array_map(fn($c) => $mapaAssist[$tipo][$c] ?? 0, $categoriasAssist),
              'backgroundColor' => $coresTipoAssist[$tipo] ?? '#8B5CF6',
          ];
      }
    ?>
    <div class="adm-kpis">
      <div class="adm-kpi"><div class="lbl">Rutura de stock — peças</div><div class="val"><?= $pctP ?><small>%</small></div></div>
      <div class="adm-kpi"><div class="lbl">Rutura de stock — produtos</div><div class="val"><?= $pctPr ?><small>%</small></div></div>
    </div>
    <?php if (empty($d['encomendas_loja']) && empty($d['tempo_resolucao_cat'])): ?>
      <div class="garantias-vazio">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
        <h2>Não há dados suficientes</h2>
        <p>Não existem dados operacionais neste período para gerar os gráficos.</p>
      </div>
    <?php else: ?>
      <div class="cat-dash-grid">
        <div class="cat-dash-card"><h3>Encomendas por loja</h3><canvas id="grOpLoja"></canvas></div>
        <div class="cat-dash-card"><h3>Tempo médio de resolução por CAT</h3><canvas id="grOpCat"></canvas></div>
        <?php if (!empty($d['assistencia_tipo_categoria'])): ?>
        <div class="cat-dash-card"><h3>Pedidos de assistência por tipo e categoria de produto</h3><canvas id="grOpAssistCategoria"></canvas></div>
        <?php endif; ?>
      </div>
      <script>
        new Chart(document.getElementById('grOpLoja'), { type: 'bar', data: { labels: <?= json_encode($labelsLoja) ?>, datasets: [{ label: 'Encomendas', data: <?= json_encode($valoresLoja) ?>, backgroundColor: '#0EA5E9', borderRadius: 6 }] }, options: { responsive: true, plugins: { legend: { display: false } } } });
        new Chart(document.getElementById('grOpCat'), { type: 'bar', data: { labels: <?= json_encode($labelsCat) ?>, datasets: [{ label: 'Horas média', data: <?= json_encode($valoresCat) ?>, backgroundColor: '#EF4444', borderRadius: 6 }] }, options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } } });
        <?php if (!empty($d['assistencia_tipo_categoria'])): ?>
        new Chart(document.getElementById('grOpAssistCategoria'), { type: 'bar', data: { labels: <?= json_encode($categoriasAssist) ?>, datasets: <?= json_encode($datasetsAssistCategoria) ?> }, options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } } } });
        <?php endif; ?>
      </script>
    <?php endif; ?>

  <?php elseif ($tema === 'marketing'): ?>
    <?php
      $labelsMeses = array_map('rotuloMesAdmin', array_column($d['novos_consumidores'], 'mes'));
      $valoresNovos = array_map('intval', array_column($d['novos_consumidores'], 'total'));
      $labelsGeo = array_column($d['distribuicao_geo'], 'regiao');
      $valoresGeo = array_map('intval', array_column($d['distribuicao_geo'], 'total'));
      $labelsCliques = array_column($d['cliques_produto'], 'nome');
      $valoresCliques = array_map('intval', array_column($d['cliques_produto'], 'total_cliques'));
      $labelsAvalCategoria = array_column($d['avaliacao_categoria'], 'categoria');
      $valoresAvalCategoria = array_map(fn($a) => round((float) $a['media'], 2), $d['avaliacao_categoria']);
    ?>
    <div class="adm-kpis">
      <div class="adm-kpi"><div class="lbl">Avaliação média de produtos</div><div class="val"><?= number_format((float) $d['avaliacoes']['produto']['media'], 1) ?> <small>★</small></div></div>
      <div class="adm-kpi"><div class="lbl">Avaliação média de assistências</div><div class="val"><?= number_format((float) $d['avaliacoes']['pedido']['media'], 1) ?> <small>★</small></div></div>
      <?php foreach ($d['conversao_carrinho'] as $c): ?>
        <div class="adm-kpi"><div class="lbl">Carrinhos — <?= $rotulosEstadoCarrinho[$c['estado']] ?? $c['estado'] ?></div><div class="val"><?= (int) $c['total'] ?></div></div>
      <?php endforeach; ?>
    </div>
    <?php if (empty($d['novos_consumidores']) && empty($d['distribuicao_geo']) && empty($d['cliques_produto'])): ?>
      <div class="garantias-vazio">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
        <h2>Não há dados suficientes</h2>
        <p>Não existem dados de marketing/clientes neste período para gerar os gráficos.</p>
      </div>
    <?php else: ?>
      <div class="cat-dash-grid">
        <div class="cat-dash-card"><h3>Novos consumidores por mês</h3><canvas id="grMktNovos"></canvas></div>
        <div class="cat-dash-card"><h3>Distribuição geográfica de clientes</h3><canvas id="grMktGeo"></canvas></div>
        <?php if (!empty($d['cliques_produto'])): ?>
        <div class="cat-dash-card"><h3>Produtos mais populares (cliques)</h3><canvas id="grMktCliques"></canvas></div>
        <?php endif; ?>
        <?php if (!empty($d['avaliacao_categoria'])): ?>
        <div class="cat-dash-card"><h3>Avaliação média por categoria de produto</h3><canvas id="grMktAvalCategoria"></canvas></div>
        <?php endif; ?>
      </div>
      <script>
        new Chart(document.getElementById('grMktNovos'), { type: 'line', data: { labels: <?= json_encode($labelsMeses) ?>, datasets: [{ label: 'Novos consumidores', data: <?= json_encode($valoresNovos) ?>, borderColor: '#10B981', backgroundColor: 'rgba(16,185,129,.15)', tension: .35, fill: true }] }, options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
        new Chart(document.getElementById('grMktGeo'), { type: 'bar', data: { labels: <?= json_encode($labelsGeo) ?>, datasets: [{ label: 'Clientes', data: <?= json_encode($valoresGeo) ?>, backgroundColor: '#0EA5E9', borderRadius: 6 }] }, options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } } });
        <?php if (!empty($d['cliques_produto'])): ?>
        new Chart(document.getElementById('grMktCliques'), { type: 'bar', data: { labels: <?= json_encode($labelsCliques) ?>, datasets: [{ label: 'Cliques', data: <?= json_encode($valoresCliques) ?>, backgroundColor: '#0071BC', borderRadius: 6 }] }, options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } } });
        <?php endif; ?>
        <?php if (!empty($d['avaliacao_categoria'])): ?>
        new Chart(document.getElementById('grMktAvalCategoria'), { type: 'bar', data: { labels: <?= json_encode($labelsAvalCategoria) ?>, datasets: [{ label: 'Avaliação média (★)', data: <?= json_encode($valoresAvalCategoria) ?>, backgroundColor: '#F59E0B', borderRadius: 6 }] }, options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, suggestedMax: 5 } } } });
        <?php endif; ?>
      </script>
    <?php endif; ?>
  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/graficoZoom.js"></script>
<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/dashboardCards.js"></script>

</body>
</html>
