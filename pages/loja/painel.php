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

$loja   = lojaDAL_obterLoja($lojaId);
$perfil = obterPerfilUtilizador(utilizadorId());

$relatorio = obterRelatorioLoja($lojaId, 30);

$encomendas = obterEncomendasDaLoja($lojaId);
$totalEncomendasAbertas = count(array_filter($encomendas, fn($e) => !in_array($e['estado'], ['entregue', 'cancelada'], true)));

$produtosStockBaixo = obterProdutosComStockBaixo($lojaId, 2);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Área Responsável de Loja — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCliente.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaAdmin.css">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="area-cliente wrap">

  <div class="ac-head">
    <span class="eyebrow"><span class="dot"></span>Área Responsável de Loja</span>
    <h1>Olá, <?= htmlspecialchars(explode(' ', utilizadorNome())[0], ENT_QUOTES, 'UTF-8') ?>.</h1>
    <?php if ($loja): ?>
      <p>Loja: <strong><?= htmlspecialchars($loja['nome'], ENT_QUOTES, 'UTF-8') ?></strong><?= !empty($loja['localizacao']) ? ' — ' . htmlspecialchars($loja['localizacao'], ENT_QUOTES, 'UTF-8') : '' ?></p>
    <?php endif; ?>
    <p>Acompanha as encomendas, apoia os clientes e consulta os indicadores da tua loja.</p>
  </div>

  <div class="adm-kpis">
    <div class="adm-kpi">
      <div class="lbl">Encomendas (30 dias)</div>
      <div class="val"><?= (int) $relatorio['total_encomendas'] ?></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Ticket médio (30 dias)</div>
      <div class="val"><?= number_format((float) $relatorio['ticket_medio'], 2, ',', '.') ?> <small>€</small></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Assistências abertas</div>
      <div class="val"><?= (int) $relatorio['assistencias_abertas'] ?></div>
    </div>
    <div class="adm-kpi">
      <div class="lbl">Assistências fechadas</div>
      <div class="val"><?= (int) $relatorio['assistencias_fechadas'] ?></div>
    </div>
  </div>

  <div class="ac-grid">

    <a href="encomendas.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg></div>
      <h3>Encomendas da loja</h3>
      <p>Consulta as encomendas associadas à tua loja e acompanha o estado de cada uma.</p>
      <?php if ($totalEncomendasAbertas > 0): ?><span class="ac-badge"><?= $totalEncomendasAbertas ?> em curso</span><?php endif; ?>
    </a>

    <a href="stock.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-6 9 6v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg></div>
      <h3>Gestão de stock</h3>
      <p>Consulta o stock dos produtos da tua loja e adiciona unidades quando chega mercadoria.</p>
    </a>

    <a href="relatorios.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg></div>
      <h3>Relatórios da loja</h3>
      <p>Indicadores da tua loja: volume de encomendas, ticket médio e assistências.</p>
    </a>

    <a href="dashboard.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg></div>
      <h3>Dashboard da loja</h3>
      <p>Gráficos interativos sobre encomendas, produtos, assistências e satisfação dos clientes.</p>
    </a>

    <a href="perfil.php" class="ac-card">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
      <h3>O meu perfil</h3>
      <p>Dados pessoais e foto.</p>
    </a>

  </div>

</main>

<?php if (!empty($produtosStockBaixo)): ?>
  <div class="loja-stock-alerta" id="lojaStockAlerta" role="alert">
    <div class="loja-stock-alerta-head">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
      <strong>Stock baixo</strong>
      <button type="button" class="loja-stock-alerta-close" id="lojaStockAlertaClose" aria-label="Fechar alerta">&times;</button>
    </div>
    <ul class="loja-stock-alerta-lista">
      <?php foreach ($produtosStockBaixo as $p): ?>
        <li><strong><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></strong> — restam apenas <?= (int) $p['quantidade_disponivel'] ?> unidade(s)</li>
      <?php endforeach; ?>
    </ul>
  </div>
  <script>
    document.getElementById('lojaStockAlertaClose').addEventListener('click', function () {
      document.getElementById('lojaStockAlerta').remove();
    });
  </script>
<?php endif; ?>

<?php include '../../includes/footer.php'; ?>

</body>
</html>
