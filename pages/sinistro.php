<?php
require_once '../includes/bll/pedidoAssistenciaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = $_POST;
    $dados['tipo'] = 'sinistro';
    $res = criarPedidoAssistencia(utilizadorId(), $dados, $_FILES['foto'] ?? null);
    $erros = $res['erros'];
    if ($res['sucesso']) {
        header('Location: assistencia.php?pedido=ok');
        exit;
    }
}

$produtos = obterProdutosParaPedido(utilizadorId());
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pedido de análise de sinistro — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/login.css">
</head>
<body class="auth-body">
<a href="#auth" class="skip">Saltar para o conteúdo</a>

<?php include '../includes/header.php'; ?>

<main class="auth" id="auth">
  <div class="auth-bg" aria-hidden="true"></div>

  <div class="auth-card" id="cardSinistro">

    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Apoio ao cliente</span>
      <h2>Pede uma <span class="accent">análise de sinistro.</span></h2>
      <p class="lead">Se o teu equipamento sofreu um dano por causas excecionais (sobretensão, inundação, etc.), descreve o ocorrido e a nossa equipa avalia o caso.</p>
      <ul class="auth-perks">
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          Avaliação por técnico especializado
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Acompanhamento na área de cliente
        </li>
      </ul>
    </aside>

    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Pedido de análise de sinistro</h1>
        <p>Descreve o que aconteceu ao equipamento.</p>
      </div>

      <?php if (!empty($erros)): ?>
        <div class="auth-alert auth-alert--err" role="alert">
          <div><ul><?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
        </div>
      <?php endif; ?>

      <form class="auth-form" action="sinistro.php" method="post" enctype="multipart/form-data">
        <div class="field">
          <label for="produto_id">Equipamento</label>
          <select id="produto_id" name="produto_id" required>
            <option value="">Seleciona o equipamento...</option>
            <?php foreach ($produtos as $p): ?>
              <option value="<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($p['modelo'] ?? '', ENT_QUOTES, 'UTF-8') ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="descricao_problema">O que aconteceu?</label>
          <textarea id="descricao_problema" name="descricao_problema" rows="5" required placeholder="Descreve as circunstâncias do dano (ex: sobretensão, queda, inundação)..."></textarea>
        </div>

        <div class="field">
          <label for="foto">Fotografia do dano (opcional)</label>
          <input id="foto" name="foto" type="file" accept="image/png, image/jpeg, image/webp">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">Submeter pedido de sinistro</button>
      </form>

      <p class="auth-switch"><a href="assistencia.php">Voltar às minhas assistências</a></p>
    </section>

  </div>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
