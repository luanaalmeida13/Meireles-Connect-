<?php
require_once '../includes/bll/utilizadorBLL.php';

if (sessaoIniciada() && ehTipo('admin')) {
    header('Location: admin/painel.php');
    exit;
}
if (sessaoIniciada() && ehTipo('cat')) {
    header('Location: cat/painel.php');
    exit;
}
if (sessaoIniciada() && ehTipo('responsavel')) {
    header('Location: loja/painel.php');
    exit;
}

$erros   = $erros   ?? [];
$valores = $valores ?? ['email' => ''];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar sessão — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/login.css">
</head>
<body class="auth-body">
<a href="#auth" class="skip">Saltar para o conteúdo</a>

<!-- HEADER -->
<?php include '../includes/header.php'; ?>

<!-- AUTH -->
<main class="auth" id="auth">
  <div class="auth-bg" aria-hidden="true"></div>

  <div class="auth-card auth-card--single">

    <!-- Lado visual / marca -->
    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Portal de Pós-Venda</span>
      <h2>Bem-vindo de volta ao <span class="accent">Meireles&nbsp;Connect.</span></h2>
      <p class="lead">Inicia sessão para gerires as tuas garantias, pedidos de assistência e serviços ao domicílio.</p>
      <ul class="auth-perks">
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          Segue as tuas reparações
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Garantias e histórico num só lugar
        </li>
      </ul>
    </aside>

    <!-- Lado do formulário -->
    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Iniciar sessão</h1>
        <p>Acede à tua área de cliente.</p>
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

      <form class="auth-form" action="login.php" method="post" novalidate>
        <div class="field">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" required autocomplete="email"
                 placeholder="nome@email.pt"
                 value="<?= htmlspecialchars($valores['email'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="field">
          <label for="password">Palavra-passe</label>
          <input id="password" name="password" type="password" required
                 autocomplete="current-password" placeholder="A tua palavra-passe">
        </div>

        <div class="auth-aux">
          <label class="auth-check">
            <input type="checkbox" name="lembrar" value="1">
            <span>Manter sessão iniciada</span>
          </label>
          <a class="auth-forgot" href="#">Esqueceste-te da palavra-passe?</a>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">
          Entrar
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <p class="auth-switch">Ainda não tens conta? <a href="registar.php">Criar conta</a></p>
    </section>

  </div>
</main>

<!-- FOOTER -->
<?php include '../includes/footer.php'; ?>

</body>
</html>