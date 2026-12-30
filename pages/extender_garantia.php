<?php
require_once '../includes/bll/garantiaBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$garantiaId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$garantia = garantiaDAL_obterParaExtensao($garantiaId, utilizadorId());
if ($garantia === null) {
    header('Location: garantias.php?ext=erro');
    exit;
}

$extensoes = obterExtensoesDisponiveis();
$erros     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $extensaoId = isset($_POST['extensao_id']) ? (int) $_POST['extensao_id'] : 0;
    $res = submeterExtensaoGarantia(utilizadorId(), $garantiaId, $extensaoId);
    if ($res['sucesso']) {
        header('Location: garantias.php?ext=ok');
        exit;
    }
    $erros = $res['erros'];
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Extensão de garantia — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/login.css">
<link rel="stylesheet" href="../CSS/extender_garantia.css">
<style>
.ext-card { max-width: 960px; }
.ext-fieldset { border: none; padding: 0; margin: 0 0 8px; }
.ext-legend { font-size: 14px; font-weight: 700; color: var(--muted-fg); margin-bottom: 16px; letter-spacing: .02em; }
.ext-options { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
@media (max-width: 560px) { .ext-options { grid-template-columns: 1fr; } }
.ext-option { position: relative; cursor: pointer; border: 2px solid var(--border); border-radius: var(--radius-lg); background: var(--bg); transition: border-color .18s, box-shadow .18s, transform .18s; overflow: hidden; display: block; }
.ext-option:hover { border-color: var(--primary); box-shadow: var(--shadow-sm); transform: translateY(-2px); }
.ext-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
.ext-option:has(input:checked) { border-color: var(--primary); background: var(--secondary); box-shadow: 0 0 0 3px rgba(0,113,188,.15); }
.ext-option.is-selected { border-color: var(--primary); background: var(--secondary); box-shadow: 0 0 0 3px rgba(0,113,188,.15); }
.ext-popular-badge { display: block; background: var(--primary); color: #fff; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-align: center; padding: 5px 10px; }
.ext-option-inner { padding: 18px 16px 20px; }
.ext-option-top { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
.ext-check { width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: transparent; transition: background .18s, border-color .18s, color .18s; }
.ext-option:has(input:checked) .ext-check, .ext-option.is-selected .ext-check { background: var(--primary); border-color: var(--primary); color: #fff; }
.ext-duration { font-family: "Poppins"; font-weight: 800; font-size: 1rem; color: var(--ink); }
.ext-price { font-family: "Poppins"; font-weight: 900; font-size: 1.6rem; color: var(--primary); letter-spacing: -.02em; line-height: 1; margin-bottom: 4px; }
.ext-price-note { font-size: 12px; color: var(--muted-fg); }
.ext-actions { display: flex; flex-direction: column; align-items: center; gap: 14px; margin-top: 8px; }
.ext-cancel { font-size: 14px; font-weight: 600; color: var(--muted-fg); transition: color .15s; }
.ext-cancel:hover { color: var(--ink); text-decoration: underline; }
</style>
</head>
<body class="auth-body">

<?php include '../includes/header.php'; ?>

<main class="auth" id="auth">
  <div class="auth-bg" aria-hidden="true"></div>

  <div class="auth-card auth-card--single ext-card">

    <!-- Lado visual / marca -->
    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Extensão de Garantia</span>
      <h2>Protege o teu equipamento por <span class="accent">mais tempo.</span></h2>
      <p class="lead">Escolhe o plano que melhor se adapta às tuas necessidades e fica coberto contra avarias e assistência técnica.</p>
      <ul class="auth-perks">
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Cobertura total contra avarias
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          Assistência técnica prioritária
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Peças e mão de obra incluídas
        </li>
      </ul>
    </aside>

    <!-- Formulário -->
    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Pedir extensão</h1>
        <p>
          <strong><?= htmlspecialchars($garantia['produto_nome'], ENT_QUOTES, 'UTF-8') ?></strong>
          &middot; Modelo <?= htmlspecialchars($garantia['modelo'], ENT_QUOTES, 'UTF-8') ?>
        </p>
      </div>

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

      <form class="auth-form" action="extender_garantia.php?id=<?= $garantiaId ?>" method="post" novalidate>

        <fieldset class="ext-fieldset">
          <legend class="ext-legend">Escolhe o plano de extensão</legend>

          <div class="ext-options">
            <?php foreach ($extensoes as $i => $ext): ?>
              <label class="ext-option <?= $i === 1 ? 'ext-option--popular' : '' ?>">
                <input
                  type="radio"
                  name="extensao_id"
                  value="<?= (int) $ext['id'] ?>"
                  <?= $i === 0 ? 'checked' : '' ?>
                  required>
                <?php if ($i === 1): ?>
                  <span class="ext-popular-badge">Mais popular</span>
                <?php endif; ?>
                <div class="ext-option-inner">
                  <div class="ext-option-top">
                    <div class="ext-check" aria-hidden="true">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg>
                    </div>
                    <span class="ext-duration">
                      <?= (int) $ext['duracao_anos'] ?> <?= $ext['duracao_anos'] == 1 ? 'ano' : 'anos' ?>
                    </span>
                  </div>
                  <div class="ext-price">
                    <?= number_format((float) $ext['preco'], 2, ',', '.') ?> €
                  </div>
                  <div class="ext-price-note">pagamento único</div>
                </div>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <div class="ext-actions">
          <button type="submit" class="btn btn-primary btn-full">
            Confirmar extensão
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
          <a href="garantias.php" class="ext-cancel">Cancelar</a>
        </div>

      </form>
    </section>

  </div>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>