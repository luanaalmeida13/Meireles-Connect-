<?php
require_once '../includes/bll/sugestaoBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = criarSugestao(utilizadorId(), $_POST['mensagem'] ?? '');
    $erros   = $res['erros'];
    $sucesso = $res['sucesso'];
}

$sugestoes = obterSugestoesDoConsumidor(utilizadorId());
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sugestões — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/login.css">
<link rel="stylesheet" href="../CSS/identificarModelo.css">
</head>
<body class="auth-body">
<a href="#auth" class="skip">Saltar para o conteúdo</a>

<?php include '../includes/header.php'; ?>

<main class="auth" id="auth">
  <div class="auth-bg" aria-hidden="true"></div>

  <div class="auth-card" id="cardSugestoes">

    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>A tua opinião conta</span>
      <h2>Sugere melhorias para o <span class="accent">portal</span>.</h2>
      <p class="lead">Diz-nos o que gostavas de ver melhorado ou o que sentes que falta. A nossa equipa lê todas as sugestões.</p>
    </aside>

    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Enviar sugestão</h1>
        <p>Escreve livremente o que queres partilhar connosco.</p>
      </div>

      <?php if ($sucesso): ?>
        <div class="auth-alert auth-alert--ok" role="status">Sugestão enviada com sucesso. Obrigado pelo teu contributo!</div>
      <?php endif; ?>
      <?php if (!empty($erros)): ?>
        <div class="auth-alert auth-alert--err" role="alert">
          <div><ul><?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
        </div>
      <?php endif; ?>

      <form class="auth-form" action="sugestoes.php" method="post">
        <div class="field">
          <label for="mensagem">A tua sugestão</label>
          <textarea id="mensagem" name="mensagem" rows="5" placeholder="Escreve aqui a tua sugestão..." required><?= isset($_POST['mensagem']) && !$sucesso ? htmlspecialchars($_POST['mensagem'], ENT_QUOTES, 'UTF-8') : '' ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">Enviar sugestão</button>
      </form>

      <?php if (!empty($sugestoes)): ?>
        <h3 class="ip-hist-title">As minhas sugestões</h3>
        <ul class="ip-hist-lista">
          <?php foreach ($sugestoes as $s): ?>
            <li>
              <span><?= date('d/m/Y', strtotime($s['data_criacao'])) ?></span>
              <span><?= htmlspecialchars(mb_strimwidth($s['mensagem'], 0, 60, '…'), ENT_QUOTES, 'UTF-8') ?></span>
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
