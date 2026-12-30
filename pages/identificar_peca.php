<?php
require_once '../includes/bll/identificacaoPecaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = criarPedidoIdentificacaoPeca(utilizadorId(), $_FILES['foto'] ?? null, $_POST['descricao'] ?? '');
    $erros   = $res['erros'];
    $sucesso = $res['sucesso'];
}

$pedidos = obterPedidosIdentificacaoPeca(utilizadorId());
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Identificar peça por foto — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/login.css">
<link rel="stylesheet" href="../CSS/identificarModelo.css">
<link rel="stylesheet" href="../CSS/identificarPeca.css">
</head>
<body class="auth-body">
<a href="#auth" class="skip">Saltar para o conteúdo</a>

<?php include '../includes/header.php'; ?>

<main class="auth" id="auth">
  <div class="auth-bg" aria-hidden="true"></div>

  <div class="auth-card" id="cardIdentificarPeca">

    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Ferramenta inteligente</span>
      <h2>Identifica uma <span class="accent">peça</span> por foto.</h2>
      <p class="lead">Fotografa a peça avariada ou que precisas de substituir. A nossa equipa identifica a referência e dá-te seguimento.</p>
      <ul class="auth-perks">
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/></svg>
          Identificação por especialista
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          Acompanha o pedido aqui mesmo
        </li>
      </ul>
    </aside>

    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Identificar peça</h1>
        <p>Carrega uma fotografia nítida da peça.</p>
      </div>

      <?php if ($sucesso): ?>
        <div class="auth-alert auth-alert--ok" role="status">Pedido enviado com sucesso. Vamos identificar a peça e dar-te seguimento.</div>
      <?php endif; ?>
      <?php if (!empty($erros)): ?>
        <div class="auth-alert auth-alert--err" role="alert">
          <div><ul><?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
        </div>
      <?php endif; ?>

      <form class="auth-form" action="identificar_peca.php" method="post" enctype="multipart/form-data">
        <div class="field">
          <label for="fotoPeca">Fotografia da peça</label>
          <input id="fotoPeca" name="foto" type="file" accept="image/png, image/jpeg, image/webp" required>
        </div>

        <div class="field">
          <label for="descricao">Descrição (opcional)</label>
          <textarea id="descricao" name="descricao" rows="3" placeholder="Em que equipamento estava esta peça? Tens a referência?"></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">Pedir identificação</button>
      </form>

      <?php if (!empty($pedidos)): ?>
        <h3 class="ip-hist-title">Os meus pedidos</h3>
        <ul class="ip-hist-lista">
          <?php foreach ($pedidos as $p): ?>
            <li>
              <span><?= date('d/m/Y', strtotime($p['data_pedido'])) ?></span>
              <span class="badge <?= $p['estado'] === 'identificada' ? 'badge-on' : ($p['estado'] === 'rejeitada' ? 'badge-rej' : 'badge-pend') ?>">
                <?= $p['estado'] === 'identificada' ? 'Identificada' : ($p['estado'] === 'rejeitada' ? 'Rejeitada' : 'Pendente') ?>
              </span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <p class="auth-switch"><a href="area_cliente.php">Voltar ao menu</a></p>
    </section>

  </div>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
