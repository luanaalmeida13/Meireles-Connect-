<?php
require_once '../includes/session.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ativar garantia pela fatura — Meireles Connect</title>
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

  <div class="auth-card" id="cardAtivarGarantia">

    <!-- Lado visual / marca -->
    <aside class="auth-aside">
      <span class="eyebrow"><span class="dot"></span>Ferramenta inteligente</span>
      <h2>Ativa a tua garantia em <span class="accent">segundos.</span></h2>
      <p class="lead">Fotografa o recibo de compra e a IA lê automaticamente a data, o modelo e o número de série — só tens de confirmar.</p>
      <ul class="auth-perks">
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
          Leitura automática da fatura por IA
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          3 anos de cobertura
        </li>
      </ul>
    </aside>

    <!-- Lado do formulário -->
    <section class="auth-form-wrap">

      <!-- PASSO 1: upload -->
      <div id="passoUpload">
        <div class="auth-head">
          <h1>Ativar garantia</h1>
          <p>Carrega uma fotografia nítida do recibo de compra.</p>
        </div>

        <div id="alertaFatura" class="auth-alert auth-alert--err" role="alert" hidden>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          <div><ul id="alertaFaturaLista"></ul></div>
        </div>

        <form class="auth-form" id="formFatura">
          <div class="field">
            <label for="fotoFatura">Fotografia do recibo / fatura</label>
            <input id="fotoFatura" name="fatura" type="file" accept="image/png, image/jpeg, image/webp" required>
          </div>

          <div id="previewFatura" class="identificar-preview" hidden></div>

          <button type="submit" class="btn btn-primary" id="btnLerFatura" style="width:100%">
            Ler fatura com IA
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </form>
      </div>

      <!-- PASSO 2: resumo / confirmação -->
      <div id="passoConfirmar" hidden>
        <div class="auth-head">
          <h1>Confirma os dados</h1>
          <p>Revê o que a IA leu na fatura antes de ativares a garantia.</p>
        </div>

        <div id="alertaConfirmar" class="auth-alert auth-alert--err" role="alert" hidden>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          <div><ul id="alertaConfirmarLista"></ul></div>
        </div>

        <div class="identificar-resultado__modelo" id="resumoFatura">
          <span class="label">Dados lidos na fatura</span>
          <span class="nome" id="resumoModelo">—</span>
          <span class="confianca" id="resumoData">—</span>
        </div>

        <form class="auth-form" id="formConfirmar">
          <input type="hidden" id="tokenFatura" name="token">
          <div class="field">
            <label for="numero_de_serie">Número de série</label>
            <input id="numero_de_serie" name="numero_de_serie" type="text" required
                   placeholder="Ex.: MR2024MI1501-00821">
            <p class="opt" id="numeroSerieHint" style="margin-top:6px"></p>
          </div>

          <button type="submit" class="btn btn-primary" id="btnConfirmarFatura" style="width:100%">
            Confirmar e ativar garantia
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
          </button>
          <button type="button" class="btn btn-outline-blue" id="btnVoltarFatura" style="width:100%;margin-top:10px">
            Tirar outra fotografia
          </button>
        </form>
      </div>

      <!-- PASSO 3: sucesso -->
      <div id="passoSucesso" hidden>
        <div class="auth-alert auth-alert--ok" role="status">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/></svg>
          Garantia ativada com sucesso! Já podes vê-la em <a href="garantias.php">as minhas garantias</a>.
        </div>
      </div>

      <p class="auth-switch">Preferes inserir os dados à mão? <a href="registar_garantia.php">Registar garantia manualmente</a></p>
      <p class="auth-switch"><a href="area_cliente.php">Voltar ao menu</a></p>
    </section>

  </div>
</main>

<?php include '../includes/footer.php'; ?>

<script src="../JS/ativarGarantiaFatura.js"></script>
</body>
</html>
