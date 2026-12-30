<?php
require_once __DIR__ . '/includes/session.php';
if (sessaoIniciada() && ehTipo('cat')) {
    header('Location: pages/cat/painel.php');
    exit;
}
if (sessaoIniciada() && ehTipo('admin')) {
    header('Location: pages/admin/painel.php');
    exit;
}
if (sessaoIniciada() && ehTipo('responsavel')) {
    header('Location: pages/loja/painel.php');
    exit;
}

require_once __DIR__ . '/includes/dal/utilizadorDAL.php';
require_once __DIR__ . '/includes/data/receitas.php';
$contactoEmailAtual = '';
if (sessaoIniciada()) {
    $utilizadorAtual = utilizadorDAL_obterPorId(utilizadorId());
    $contactoEmailAtual = $utilizadorAtual['email'] ?? '';
}
$contactoSucesso = isset($_GET['contacto']) && $_GET['contacto'] === 'ok';
$contactoErro = $_SESSION['contacto_erro'] ?? null;
unset($_SESSION['contacto_erro']);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meireles Connect — Portal de Pós-Venda</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="CSS/index.css">
</head>
<body>

<a href="#conteudo-principal" class="skip-link">Saltar para o conteúdo</a>

<div class="toast" id="toast" role="status" aria-live="polite">
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
  <span id="toastMsg"></span>
</div>

<?php include 'includes/header.php'; ?>

<section class="hero" id="top" aria-labelledby="hero-title">
  <div class="hero-left">
    <span class="hero-eyebrow">
      <span class="eyebrow-dot" aria-hidden="true"></span>
      Tradição, Qualidade, Portugalidade
    </span>
    <h1 id="hero-title">
      O teu eletrodoméstico,
      <em>sempre acompanhado.</em>
    </h1>
    <p class="hero-lead">Assistência técnica, peças originais, garantias e serviços ao domicílio — tudo num só portal. Compraste Meireles? Nós tratamos do resto.</p>

    <div class="hero-ctas">
      <a href="#servicos" class="btn btn-primary btn-lg">
        Ver todos os serviços
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
      <a href="pages/assistencia.php" class="btn btn-outline-white btn-lg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        Seguir reparação
      </a>
    </div>

    <!-- Stats em linha -->
    <div class="hero-stats" role="list">
      <div role="listitem"><strong>2M+</strong><span>Clientes em Portugal</span></div>
      <div role="listitem"><strong>48h</strong><span>Resposta garantida</span></div>
      <div role="listitem"><strong>3 anos</strong><span>Garantia incluída</span></div>
    </div>
  </div>

  <div class="hero-right">
    <div class="hero-photo-frame">
      <img src="img/hero.jpg" alt="" aria-hidden="true" class="hero-photo">
      <div class="hero-photo-overlay"></div>
    </div>

    <div class="hero-quick-card" role="region" aria-label="Ações rápidas">
      <div class="hq-label">O que precisas hoje?</div>
      <div class="hq-grid">
        <button class="hq-btn" onclick="loc('#servicos')" aria-label="Pedir reparação">
          <span class="hq-ic" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4l-7 7 2 2 7-7a4 4 0 0 0 5.4-5.4l-2.6 2.6-2-2 2.6-2.6z"/></svg>
          </span>
          <span class="hq-label-btn">Reparação</span>
        </button>
        <button class="hq-btn" onclick="location.href='pages/catalogo.php?tab=pecas'" aria-label="Encontrar peça">
          <span class="hq-ic" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9"/></svg>
          </span>
          <span class="hq-label-btn">Peças</span>
        </button>
        <button class="hq-btn" onclick="location.href='pages/assistencia.php'" aria-label="Ver estado da reparação">
          <span class="hq-ic" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </span>
          <span class="hq-label-btn">Estado</span>
        </button>
        <button class="hq-btn" onclick="location.href='pages/ativar_garantia_fatura.php'" aria-label="Ativar garantia">
          <span class="hq-ic" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </span>
          <span class="hq-label-btn">Garantia</span>
        </button>
      </div>
      <div class="hq-phone">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 3.07 14.9 19.79 19.79 0 0 1 .07 6.22 2 2 0 0 1 2.05 4h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L6.03 11.9a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 20 20.92z"/></svg>
        Linha de apoio: <a href="tel:808200200">808 200 200</a>
      </div>
    </div>
  </div>
</section>

<div class="trust-strip" role="list" aria-label="Compromissos Meireles">
  <div class="trust-item" role="listitem">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
    Técnicos certificados em todo o país
  </div>
  <div class="trust-item" role="listitem">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    Peças originais garantidas
  </div>
  <div class="trust-item" role="listitem">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.5"/><path d="M21 3v6h-6"/></svg>
    Serviço ao domicílio em 48h
  </div>
  <div class="trust-item" role="listitem">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
    Satisfação garantida ou devolvemos
  </div>
</div>

<main id="conteudo-principal">

<section class="section section-ai" id="ia-tools" aria-labelledby="ai-title">
  <div class="wrap">
    <div class="section-header">
      <div class="section-kicker">Ferramentas inteligentes</div>
      <h2 id="ai-title">A IA e a nossa equipa ao serviço da tua cozinha</h2>
      <p>Não sabes o modelo? Não reconheces a peça? Fotografa e tratamos do resto.</p>
    </div>

    <div class="ai-tools-grid">

      <div class="ai-tool-card" id="cardIdentificar">
        <div class="ai-tool-top">
          <div class="ai-badge">IA</div>
          <div class="ai-tool-ic" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
          </div>
        </div>
        <h3>Identificar modelo por foto</h3>
        <p>Tira uma foto ao teu eletrodoméstico e a IA identifica o modelo exato, para encontrares as peças certas.</p>
        <a href="pages/identificar_modelo.php" class="btn btn-primary btn-full">
          Identificar modelo
        </a>
      </div>

      <div class="ai-tool-card">
        <div class="ai-tool-top">
          <div class="ai-badge">A nossa equipa</div>
          <div class="ai-tool-ic" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/><path d="M19 4v3M22 5h-3" stroke-linecap="round"/></svg>
          </div>
        </div>
        <h3>Identificar peça por foto</h3>
        <p>Assinala a peça danificada numa fotografia e a nossa equipa identifica-a e envia-te um orçamento.</p>
        <a href="pages/identificar_peca.php" class="btn btn-primary btn-full">Enviar para análise</a>
      </div>

      <div class="ai-tool-card">
        <div class="ai-tool-top">
          <div class="ai-badge">IA</div>
          <div class="ai-tool-ic" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
          </div>
        </div>
        <h3>Ativar garantia pela fatura</h3>
        <p>Fotografa o teu recibo de compra e a IA extrai automaticamente a data, o modelo e o número de série para ativar a garantia.</p>
        <a href="pages/ativar_garantia_fatura.php" class="btn btn-primary btn-full">Ativar garantia</a>
      </div>

    </div>
  </div>
</section>

<section class="section section-alt" id="cat" aria-labelledby="cat-title">
  <div class="wrap">
    <div class="section-header-row">
      <div>
        <div class="section-kicker">Catálogo</div>
        <h2 id="cat-title">Explore os nossos produtos</h2>
        <p>Toda a gama Meireles — com ficha técnica, peças e acessórios compatíveis.</p>
      </div>
      <a href="pages/catalogo.php?tab=produtos" class="link-more">
        Ver catálogo completo
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
      </a>
    </div>

    <div class="cat-shelf" id="catGrid" role="list" aria-label="Categorias de produtos"></div>

    <div class="section-kicker" style="margin-top:48px;margin-bottom:16px">Mais procurados</div>
    <div class="prod-shelf" id="prodGrid" role="list" aria-label="Produtos em destaque"></div>
  </div>
</section>

<section class="section" id="servicos" aria-labelledby="serv-title">
  <div class="wrap">
    <div class="section-header">
      <div class="section-kicker">Serviços de pós-venda</div>
      <h2 id="serv-title">Tudo o que o teu equipamento precisa</h2>
      <p>Da montagem à reparação, da garantia ao sinistro — mesmo que tenhas comprado noutra loja.</p>
    </div>
    <div class="serv-grid" id="servGrid" role="list" aria-label="Serviços disponíveis"></div>
  </div>
</section>

<section class="section section-alt" id="receitas" aria-labelledby="rec-title">
  <div class="wrap">
    <div class="section-header-row">
      <div>
        <div class="section-kicker">A Marca · acesso livre</div>
        <h2 id="rec-title">Receitas para o seu fogão</h2>
        <p>Conteúdo gratuito, sem registo — receitas para os seus equipamento.</p>
      </div>
      <a href="pages/receitas.php" class="link-more">
        Ver todas
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
      </a>
    </div>
    <div class="rec-grid" id="recGrid" role="list" aria-label="Receitas em destaque">
      <?php foreach (array_slice(obterReceitas(), 0, 3) as $r): ?>
      <a class="rec-card" href="pages/receita.php?slug=<?= urlencode($r['slug']) ?>" role="listitem" aria-label="Receita: <?= htmlspecialchars($r['titulo'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($r['meta'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="rec-video-thumb">
          <img src="<?= htmlspecialchars($r['imagem'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($r['titulo'], ENT_QUOTES, 'UTF-8') ?>">
          <span class="rec-play" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
        </div>
        <div class="rec-body">
          <span class="rec-free">Acesso livre</span>
          <h3><?= htmlspecialchars($r['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
          <div class="rec-meta"><?= htmlspecialchars($r['meta'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="faq" aria-labelledby="faq-title">
  <div class="wrap wrap-narrow">
    <div class="section-header" style="text-align:center">
      <div class="section-kicker">Ajuda</div>
      <h2 id="faq-title">Perguntas frequentes</h2>
    </div>
    <div class="faq-search-wrap" role="search">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="search" id="faqSearch" placeholder="Pesquisar nas perguntas frequentes..." aria-label="Pesquisar FAQ" oninput="filterFaq()">
    </div>
    <div class="faq-cats" id="faqCats" role="list" aria-label="Filtros de categoria FAQ"></div>
    <div id="faqList" aria-live="polite"></div>
  </div>
</section>

<section class="section section-alt" id="contactos" aria-labelledby="contact-title">
  <div class="wrap">
    <div class="section-header">
      <div class="section-kicker">Contactos</div>
      <h2 id="contact-title">Fala connosco como preferires</h2>
      <p>Escolhe a forma mais cómoda — respondemos em 48 horas úteis.</p>
    </div>

    <div class="contact-layout">
      <div class="contact-channels">
        <a class="channel-card channel-phone" href="tel:224119130" aria-label="Ligar para 22 411 91 30">
          <div class="channel-ic" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.18 14.9 19.79 19.79 0 0 1 1.11 6.22 2 2 0 0 1 3.09 4h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L7.09 11.9a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 21 20.92z"/></svg>
          </div>
          <div class="channel-info">
            <div class="channel-name">Telefone</div>
            <div class="channel-value">22 411 91 30</div>
            <div class="channel-note">Seg–Sex · 9h–19h · chamada nacional</div>
          </div>
        </a>
        <a class="channel-card channel-wa" href="https://wa.me/351224119130" target="_blank" rel="noopener" aria-label="Contactar por WhatsApp">
          <div class="channel-ic" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.6.1l-.8 1c-.1.2-.3.2-.6.1-.8-.4-1.6-.8-2.3-1.6-.6-.6-1-1.3-1.4-2-.1-.3 0-.4.1-.6l.4-.5c.1-.2.2-.3.3-.5 0-.2 0-.3 0-.5l-.8-2c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.8.7-1 1.6-1 2.7 0 1.6 1.2 3.2 1.4 3.4.2.2 2.3 3.6 5.7 5 .8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 1.7-.7 2-1.4.2-.6.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg>
          </div>
          <div class="channel-info">
            <div class="channel-name">WhatsApp</div>
            <div class="channel-value">22 411 91 30</div>
            <div class="channel-note">Resposta rápida · toca para abrir conversa</div>
          </div>
        </a>
      </div>

      <div class="contact-form-card" id="contactForm">
        <h3>Tens uma pergunta? Fala connosco!</h3>
        <p class="form-sub">Resposta em até 48 horas úteis.</p>
        <?php if ($contactoSucesso): ?>
          <p class="form-msg form-msg-ok">O teu pedido foi enviado! Vais receber um email de confirmação em breve.</p>
        <?php endif; ?>
        <?php if ($contactoErro): ?>
          <p class="form-msg form-msg-erro"><?= htmlspecialchars($contactoErro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form action="pages/contacto_submeter.php" method="post" novalidate>
          <div class="form-field">
            <label for="cf-name">Nome completo</label>
            <input id="cf-name" name="nome" type="text" required placeholder="O teu nome" autocomplete="name">
          </div>
          <div class="form-field">
            <label for="cf-email">Email</label>
            <input id="cf-email" name="email" type="email" required placeholder="nome@email.pt" autocomplete="email" value="<?= htmlspecialchars($contactoEmailAtual, ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div class="form-field">
            <label for="cf-type">Assunto</label>
            <select id="cf-type" onchange="toggleAssuntoOutro(this)">
              <option>Pedido de assistência técnica</option>
              <option>Serviço ao domicílio (montagem/reparação)</option>
              <option>Análise de sinistro</option>
              <option>Extensão de garantia</option>
              <option>Recolha e reciclagem</option>
              <option>Subscrição de consumíveis</option>
              <option>Peça não disponível na nossa Loja</option>
              <option>Visita ao showroom</option>
              <option>Outro</option>
            </select>
            <input id="cf-type-outro" type="text" name="assunto_outro" placeholder="Indica o assunto" class="form-field-outro" hidden>
          </div>
          <input type="hidden" id="cf-assunto" name="assunto" value="Pedido de assistência técnica">
          <div class="form-field">
            <label for="cf-msg">Mensagem</label>
            <textarea id="cf-msg" name="mensagem" placeholder="Descreve o teu pedido..." rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full btn-lg">Enviar pedido</button>
        </form>
      </div>
    </div>
  </div>
</section>

</main>

<?php include 'includes/footer.php'; ?>

<script>window.AI_API_URL = <?= json_encode(getenv('AI_API_URL') ?: 'http://localhost:8000') ?>;</script>
<script src="JS/index.js"></script>
</body>
</html>
