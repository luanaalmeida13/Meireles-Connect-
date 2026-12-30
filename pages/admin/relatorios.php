<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$relatorio = $_GET['relatorio'] ?? 'vendas';
$filtros = ['inicio' => $_GET['inicio'] ?? null, 'fim' => $_GET['fim'] ?? null];
[$inicio, $fim] = obterIntervaloFiltro($filtros);

$relatorios = [
    'vendas'       => 'Vendas e receitas',
    'encomendas'   => 'Encomendas em curso',
    'assistencia'  => 'Pedidos de assistência',
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Relatórios — Área Administrador</title>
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
    <h1>Relatórios</h1>
    <p>Vendas, encomendas e pedidos de assistência, com filtragem temporal e exportação.</p>
  </div>

  <div class="adm-tabs">
    <?php foreach ($relatorios as $codigo => $nome): ?>
      <a href="relatorios.php?relatorio=<?= $codigo ?>&inicio=<?= htmlspecialchars($inicio) ?>&fim=<?= htmlspecialchars($fim) ?>" class="adm-tab<?= $relatorio === $codigo ? ' is-active' : '' ?>"><?= $nome ?></a>
    <?php endforeach; ?>
  </div>

  <form class="adm-filtros" method="get" action="relatorios.php">
    <input type="hidden" name="relatorio" value="<?= htmlspecialchars($relatorio, ENT_QUOTES, 'UTF-8') ?>">
    <div class="field"><label>De</label><input type="date" name="inicio" value="<?= htmlspecialchars($inicio, ENT_QUOTES, 'UTF-8') ?>"></div>
    <div class="field"><label>Até</label><input type="date" name="fim" value="<?= htmlspecialchars($fim, ENT_QUOTES, 'UTF-8') ?>"></div>
    <div class="field"><label aria-hidden="true">&nbsp;</label><button type="submit" class="btn btn-adm">Aplicar</button></div>
    <div class="field">
      <label aria-hidden="true">&nbsp;</label>
      <?php if ($relatorio === 'vendas'): ?>
        <a class="btn btn-ghost" href="export.php?tipo=encomendas">Exportar para Excel</a>
      <?php elseif ($relatorio === 'encomendas'): ?>
        <a class="btn btn-ghost" href="export.php?tipo=encomendas">Exportar para Excel</a>
      <?php else: ?>
        <a class="btn btn-ghost" href="export.php?tipo=assistencia">Exportar para Excel</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($relatorio === 'vendas'): ?>
    <?php
      $resumo = adminDAL_resumoEncomendas($inicio, $fim);
      $porMes = adminDAL_receitaPorMes($inicio, $fim);
      $porCategoria = adminDAL_receitaPorCategoria($inicio, $fim);
      $porMarca = adminDAL_receitaPorMarca($inicio, $fim);
      $porCanal = adminDAL_receitaPorCanalPagamento($inicio, $fim);
    ?>
    <div class="adm-kpis">
      <div class="adm-kpi"><div class="lbl">Receita total</div><div class="val"><?= number_format((float) $resumo['receita'], 2, ',', '.') ?> €</div></div>
      <div class="adm-kpi"><div class="lbl">Encomendas</div><div class="val"><?= (int) $resumo['total'] ?></div></div>
      <div class="adm-kpi"><div class="lbl">Ticket médio</div><div class="val"><?= number_format((float) $resumo['ticket_medio'], 2, ',', '.') ?> €</div></div>
    </div>

    <?php if (empty($porMes) && empty($porCategoria) && empty($porMarca) && empty($porCanal)): ?>
      <div class="garantias-vazio">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
        <h2>Não há dados suficientes</h2>
        <p>Não existem vendas registadas neste período. Tenta alargar o intervalo de datas.</p>
      </div>
    <?php else: ?>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>Mês</th><th>Encomendas</th><th>Receita</th></tr></thead>
          <tbody>
            <?php foreach ($porMes as $m): ?>
              <tr><td><?= rotuloMesAdmin($m['mes']) ?></td><td><?= (int) $m['encomendas'] ?></td><td><?= number_format((float) $m['total'], 2, ',', '.') ?> €</td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="ac-sub-head"><h2>Por categoria</h2></div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>Categoria</th><th>Receita</th></tr></thead>
          <tbody><?php foreach ($porCategoria as $c): ?><tr><td><?= htmlspecialchars($c['categoria'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td><td><?= number_format((float) $c['receita'], 2, ',', '.') ?> €</td></tr><?php endforeach; ?></tbody>
        </table>
      </div>

      <div class="ac-sub-head"><h2>Por marca</h2></div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>Marca</th><th>Receita</th></tr></thead>
          <tbody><?php foreach ($porMarca as $m): ?><tr><td><?= htmlspecialchars($m['marca'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td><td><?= number_format((float) $m['receita'], 2, ',', '.') ?> €</td></tr><?php endforeach; ?></tbody>
        </table>
      </div>

      <div class="ac-sub-head"><h2>Por canal de pagamento</h2></div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>Canal</th><th>Receita</th></tr></thead>
          <tbody><?php foreach ($porCanal as $c): ?><tr><td><?= htmlspecialchars($c['canal'], ENT_QUOTES, 'UTF-8') ?></td><td><?= number_format((float) $c['receita'], 2, ',', '.') ?> €</td></tr><?php endforeach; ?></tbody>
        </table>
      </div>
    <?php endif; ?>

  <?php elseif ($relatorio === 'encomendas'): ?>
    <?php
      $porEstado = adminDAL_encomendasPorEstado($inicio, $fim);
      $porLoja = adminDAL_encomendasPorLoja($inicio, $fim);
      $rotulosEstado = ['processamento' => 'Processamento', 'pago' => 'Pago', 'expedicao' => 'Expedição', 'transito' => 'Em trânsito', 'entregue' => 'Entregue', 'cancelada' => 'Cancelada'];
    ?>
    <?php if (empty($porEstado) && empty($porLoja)): ?>
      <div class="garantias-vazio">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
        <h2>Não há dados suficientes</h2>
        <p>Não existem encomendas neste período. Tenta alargar o intervalo de datas.</p>
      </div>
    <?php else: ?>
      <div class="ac-sub-head"><h2>Por estado</h2></div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>Estado</th><th>Total</th></tr></thead>
          <tbody><?php foreach ($porEstado as $e): ?><tr><td><?= $rotulosEstado[$e['estado']] ?? $e['estado'] ?></td><td><?= (int) $e['total'] ?></td></tr><?php endforeach; ?></tbody>
        </table>
      </div>
      <div class="ac-sub-head"><h2>Por loja</h2></div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>Loja</th><th>Encomendas</th><th>Receita</th></tr></thead>
          <tbody><?php foreach ($porLoja as $l): ?><tr><td><?= htmlspecialchars($l['loja'], ENT_QUOTES, 'UTF-8') ?></td><td><?= (int) $l['total'] ?></td><td><?= number_format((float) $l['receita'], 2, ',', '.') ?> €</td></tr><?php endforeach; ?></tbody>
        </table>
      </div>
    <?php endif; ?>

  <?php else: ?>
    <?php
      $porEstado = adminDAL_assistenciasPorEstadoGlobal($inicio, $fim);
      $tempoCat  = adminDAL_tempoResolucaoPorCat($inicio, $fim);
      $rotulosEstado = ['aberto' => 'Aberto', 'em_diagnostico' => 'Em diagnóstico', 'em_reparacao' => 'Em reparação', 'concluido' => 'Concluído', 'fechado' => 'Fechado'];
    ?>
    <?php if (empty($porEstado) && empty($tempoCat)): ?>
      <div class="garantias-vazio">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/></svg>
        <h2>Não há dados suficientes</h2>
        <p>Não existem pedidos de assistência neste período. Tenta alargar o intervalo de datas.</p>
      </div>
    <?php else: ?>
      <div class="ac-sub-head"><h2>Por estado</h2></div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>Estado</th><th>Total</th></tr></thead>
          <tbody><?php foreach ($porEstado as $e): ?><tr><td><?= $rotulosEstado[$e['estado']] ?? $e['estado'] ?></td><td><?= (int) $e['total'] ?></td></tr><?php endforeach; ?></tbody>
        </table>
      </div>
      <div class="ac-sub-head"><h2>Tempo médio de resolução por CAT</h2></div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead><tr><th>CAT</th><th>Pedidos concluídos</th><th>Tempo médio</th></tr></thead>
          <tbody>
            <?php foreach ($tempoCat as $t): ?>
              <tr><td><?= htmlspecialchars($t['cat_nome'], ENT_QUOTES, 'UTF-8') ?></td><td><?= (int) $t['total'] ?></td><td><?= round((float) $t['horas_media'], 1) ?> h</td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

</body>
</html>
