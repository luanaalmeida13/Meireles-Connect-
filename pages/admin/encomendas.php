<?php
require_once '../../includes/bll/adminBLL.php';
require_once '../../includes/bll/lojaBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

processarEntregasAutomaticas();

$estadoFiltro = $_GET['estado'] ?? '';
$lojaFiltro   = $_GET['loja_id'] ?? '';

$filtros = array_filter(['estado' => $estadoFiltro, 'loja_id' => $lojaFiltro], fn($v) => $v !== '');
$encomendas = adminDAL_listarEncomendas($filtros);
$lojas = adminDAL_listarLojas();

$totalReceita = array_sum(array_column(array_filter($encomendas, fn($e) => $e['estado'] !== 'cancelada'), 'valor_total'));

$rotulosEstado = [
    'processamento' => 'Processamento', 'pago' => 'Pago', 'expedicao' => 'Expedição',
    'transito' => 'Em trânsito', 'entregue' => 'Entregue', 'cancelada' => 'Cancelada',
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de encomendas — Área Administrador</title>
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
    <h1>Gestão de encomendas</h1>
    <p>Acompanha todas as encomendas em curso por estado e por loja.</p>
  </div>

  <div class="adm-kpis">
    <div class="adm-kpi"><div class="lbl">Encomendas (filtro atual)</div><div class="val"><?= count($encomendas) ?></div></div>
    <div class="adm-kpi"><div class="lbl">Receita (exclui canceladas)</div><div class="val"><?= number_format($totalReceita, 2, ',', '.') ?> €</div></div>
  </div>

  <form class="adm-filtros" method="get" action="encomendas.php">
    <div class="field">
      <label>Estado</label>
      <select name="estado">
        <option value="">Todos</option>
        <?php foreach ($rotulosEstado as $codigo => $rotulo): ?>
          <option value="<?= $codigo ?>" <?= $estadoFiltro === $codigo ? 'selected' : '' ?>><?= $rotulo ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label>Loja</label>
      <select name="loja_id">
        <option value="">Todas</option>
        <?php foreach ($lojas as $l): ?>
          <option value="<?= $l['id'] ?>" <?= (string) $lojaFiltro === (string) $l['id'] ? 'selected' : '' ?>><?= htmlspecialchars($l['nome'], ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field"><label aria-hidden="true">&nbsp;</label><button type="submit" class="btn btn-adm">Filtrar</button></div>
    <div class="field">
      <label aria-hidden="true">&nbsp;</label>
      <a class="btn btn-ghost" href="export.php?tipo=encomendas&estado=<?= urlencode($estadoFiltro) ?>&loja_id=<?= urlencode($lojaFiltro) ?>">Exportar para Excel</a>
    </div>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>ID</th><th>Cliente</th><th>Loja</th><th>Estado</th><th>Data</th><th>Valor</th></tr></thead>
      <tbody>
        <?php foreach ($encomendas as $e): ?>
        <tr>
          <td>#<?= $e['id'] ?></td>
          <td><?= htmlspecialchars($e['consumidor_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($e['loja_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="badge badge-info"><?= $rotulosEstado[$e['estado']] ?? $e['estado'] ?></span></td>
          <td><?= htmlspecialchars($e['data_de_criacao'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= number_format((float) $e['valor_total'], 2, ',', '.') ?> €</td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($encomendas)): ?><tr><td colspan="6">Sem encomendas para mostrar.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
