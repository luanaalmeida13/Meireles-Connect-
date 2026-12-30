<?php
require_once '../includes/bll/utilizadorBLL.php';

$erros   = $erros   ?? [];
$valores = $valores ?? ['nome' => '', 'email' => '', 'telefone' => '', 'morada' => ''];
$sucesso = $sucesso ?? false;
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Criar conta — Meireles Connect</title>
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

  <div class="auth-card">

    <!-- Lado visual / marca -->
    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Portal de Pós-Venda</span>
      <h2>Junta-te ao <span class="accent">Meireles&nbsp;Connect.</span></h2>
      <p class="lead">Cria a tua conta e tem num só sítio as garantias, pedidos de assistência, peças e serviços ao domicílio dos teus eletrodomésticos.</p>
      <ul class="auth-perks">
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Gestão de garantias num clique
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          Acompanha as reparações em tempo real
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Histórico e dados sempre disponíveis
        </li>
      </ul>
    </aside>

    <!-- Lado do formulário -->
    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Criar conta</h1>
        <p>Demora menos de um minuto.</p>
      </div>

      <?php if ($sucesso): ?>
        <div class="auth-alert auth-alert--ok" role="status">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/></svg>
          Conta criada com sucesso! Já podes <a href="login.php">iniciar sessão</a>.
        </div>
      <?php endif; ?>

      <?php if (!empty($erros)): ?>
        <div class="auth-alert auth-alert--err" role="alert">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          <div>
            <strong>Não foi possível criar a conta:</strong>
            <ul>
              <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endif; ?>

      <form class="auth-form" action="registar.php" method="post" novalidate>
        <div class="field">
          <label for="nome">Nome completo</label>
          <input id="nome" name="nome" type="text" required autocomplete="name"
                 placeholder="O teu nome"
                 value="<?= htmlspecialchars($valores['nome'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" required autocomplete="email"
                 placeholder="nome@email.pt"
                 value="<?= htmlspecialchars($valores['email'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="auth-row">
          <div class="field">
            <label for="telefone">Telefone <span class="opt">(opcional)</span></label>
            <input id="telefone" name="telefone" type="tel" autocomplete="tel"
                   placeholder="912 345 678"
                   value="<?= htmlspecialchars($valores['telefone'], ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div class="field">
            <label for="morada">Morada <span class="opt">(opcional)</span></label>
            <input id="morada" name="morada" type="text" autocomplete="street-address"
                   placeholder="Rua, nº, localidade"
                   value="<?= htmlspecialchars($valores['morada'], ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>

        <div class="auth-row">
          <div class="field">
            <label for="password">Palavra-passe</label>
            <input id="password" name="password" type="password" required
                   autocomplete="new-password" placeholder="Mínimo 8 caracteres">
          </div>
          <div class="field">
            <label for="password_confirmar">Confirmar palavra-passe</label>
            <input id="password_confirmar" name="password_confirmar" type="password" required
                   autocomplete="new-password" placeholder="Repete a palavra-passe">
          </div>
        </div>

        <label class="auth-check">
          <input type="checkbox" name="termos" value="1" required>
          <span>Aceito os <a href="#">Termos de Utilização</a> e a <a href="#">Política de Privacidade</a>.</span>
        </label>

        <button type="submit" class="btn btn-primary" style="width:100%">
          Criar conta
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <p class="auth-switch">Já tens conta? <a href="login.php">Iniciar sessão</a></p>
    </section>

  </div>
</main>

<!-- FOOTER -->
<?php include '../includes/footer.php'; ?>

</body>
</html>