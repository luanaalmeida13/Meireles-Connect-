<?php
require_once '../includes/bll/garantiaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$erros   = [];
$sucesso = false;
$serie   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serie = trim($_POST['numero_de_serie'] ?? '');
    $res = registarGarantia(
        utilizadorId(),
        $serie,
        $_FILES['fatura'] ?? null
    );
    $erros   = $res['erros'];
    $sucesso = $res['sucesso'];
    if ($sucesso) { $serie = ''; }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registar garantia — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/login.css">
</head>
<body class="auth-body">

<?php include '../includes/header.php'; ?>

<main class="auth" id="auth">
  <div class="auth-bg" aria-hidden="true"></div>

  <div class="auth-card auth-card--single">

    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Pós-Venda</span>
      <h2>Regista a tua <span class="accent">garantia.</span></h2>
      <p class="lead">Indica o número de série do teu eletrodoméstico e anexa a fatura. A cobertura é de 3 anos a partir da data de venda.</p>
      <ul class="auth-perks">
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          3 anos de cobertura
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/></svg>
          Validação rápida pelo nº de série
        </li>
      </ul>
    </aside>

    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Registar garantia</h1>
        <p>Preenche os dados do produto.</p>
      </div>

      <?php if ($sucesso): ?>
        <div class="auth-alert auth-alert--ok" role="status">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/></svg>
          Garantia registada com sucesso! Já podes vê-la em <a href="garantias.php">as minhas garantias</a>.
        </div>
      <?php endif; ?>

      <?php if (!empty($erros)): ?>
        <div class="auth-alert auth-alert--err" role="alert">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          <div>
            <ul>
              <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endif; ?>

      <form class="auth-form" action="registar_garantia.php" method="post" enctype="multipart/form-data" novalidate>
        <div class="field">
          <label for="numero_de_serie">Número de série</label>
          <input id="numero_de_serie" name="numero_de_serie" type="text" required
                 placeholder="Ex.: MR2024MI1501-00821"
                 value="<?= htmlspecialchars($serie, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="field">
          <label for="fatura">Fatura <span class="opt">(JPG, PNG ou PDF, máx. 5 MB)</span></label>
          <input id="fatura" name="fatura" type="file" accept=".jpg,.jpeg,.png,.pdf" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">
          Registar garantia
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <p class="auth-switch">Voltar a <a href="garantias.php">as minhas garantias</a></p>
    </section>

  </div>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>