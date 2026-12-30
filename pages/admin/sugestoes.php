<?php
require_once '../../includes/bll/sugestaoBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$sugestoes = obterSugestoesAdmin();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sugestões de clientes — Área Administrador</title>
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
    <h1>Sugestões de clientes</h1>
    <p>Vista global de todas as sugestões enviadas pelos clientes para melhorias do portal.</p>
  </div>

  <?php if (empty($sugestoes)): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      <h2>Sem sugestões</h2>
      <p>Quando um cliente enviar uma sugestão, aparece aqui.</p>
    </div>
  <?php else: ?>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>ID</th><th>Cliente</th><th>Email</th><th>Sugestão</th><th>Data</th></tr></thead>
        <tbody>
          <?php foreach ($sugestoes as $s): ?>
          <tr>
            <td>#<?= $s['id'] ?></td>
            <td><?= htmlspecialchars($s['consumidor_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($s['consumidor_email'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= nl2br(htmlspecialchars($s['mensagem'], ENT_QUOTES, 'UTF-8')) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($s['data_criacao'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
