<?php
require_once '../../includes/bll/adminBLL.php';
require_once '../../includes/bll/utilizadorBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = atualizarPerfilUtilizador(utilizadorId(), $_POST, $_FILES['foto'] ?? null);
    $erros   = $res['erros'];
    $sucesso = $res['sucesso'];
}

$perfil = obterPerfilUtilizador(utilizadorId());
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>O meu perfil — Área Administrador</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/login.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/perfil.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaAdmin.css">
</head>
<body class="auth-body">
<a href="#auth" class="skip">Saltar para o conteúdo</a>

<?php include '../../includes/header.php'; ?>

<main class="auth" id="auth">
  <div class="auth-bg" aria-hidden="true"></div>

  <div class="auth-card" id="cardPerfil">

    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Área Administrador</span>
      <div class="perfil-titulo-row">
        <h2>O teu <span class="accent">perfil.</span></h2>
        <div class="perfil-foto-preview">
          <?php if (!empty($perfil['foto'])): ?>
            <img src="../../<?= htmlspecialchars($perfil['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil">
          <?php else: ?>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <?php endif; ?>
        </div>
      </div>
      <p class="lead">Mantém os teus dados atualizados.</p>
    </aside>

    <section class="auth-form-wrap">
      <div class="auth-head">
        <h1>Editar perfil</h1>
        <p>Atualiza os teus dados pessoais.</p>
      </div>

      <?php if ($sucesso): ?>
        <div class="auth-alert auth-alert--ok" role="status">Perfil atualizado com sucesso.</div>
      <?php endif; ?>
      <?php if (!empty($erros)): ?>
        <div class="auth-alert auth-alert--err" role="alert">
          <div><ul><?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
        </div>
      <?php endif; ?>

      <form class="auth-form" action="perfil.php" method="post" enctype="multipart/form-data">
        <div class="field">
          <label for="nome">Nome</label>
          <input id="nome" name="nome" type="text" required value="<?= htmlspecialchars($perfil['nome'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" required value="<?= htmlspecialchars($perfil['email'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="field">
          <label for="telefone">Telefone</label>
          <input id="telefone" name="telefone" type="text" value="<?= htmlspecialchars($perfil['telefone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="field">
          <label for="morada">Morada</label>
          <input id="morada" name="morada" type="text" value="<?= htmlspecialchars($perfil['morada'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="field">
          <label for="foto">Foto de perfil</label>
          <input id="foto" name="foto" type="file" accept="image/png, image/jpeg, image/webp">
        </div>

        <button type="submit" class="btn btn-adm" style="width:100%">Guardar alterações</button>
      </form>

      <p class="auth-switch"><a href="painel.php">Voltar ao menu</a></p>
    </section>

  </div>
</main>

<?php include '../../includes/footer.php'; ?>

</body>
</html>
