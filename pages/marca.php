<?php
require_once '../includes/dal/lojaDAL.php';

$lojas = lojaDAL_listarTodas();
$sede = null;
foreach ($lojas as $l) {
    if (str_contains($l['nome'], 'Sede')) { $sede = $l; break; }
}
$sede = $sede ?? ($lojas[0] ?? null);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>A Marca — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../CSS/index.css">
<link rel="stylesheet" href="../CSS/marca.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main>

  <!-- ===== HERO ===== -->
  <section class="marca-hero">
    <div class="wrap">
      <span class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>A Marca</span>
      <h1>Feita em Portugal, pensada para a tua cozinha.</h1>
      <p>Desde 1955 que a Meireles acompanha as famílias portuguesas — da sede em Gandra até às lojas espalhadas pelo país.</p>
    </div>
  </section>

  <!-- ===== ONDE NOS ENCONTRAR ===== -->
  <section class="section" id="onde-encontrar" aria-labelledby="onde-title">
    <div class="wrap">
      <div class="section-header">
        <div class="section-kicker">Onde nos encontrar</div>
        <h2 id="onde-title">A nossa sede</h2>
        <p>Visita-nos para conheceres a gama completa e falares com a nossa equipa.</p>
      </div>

      <div class="marca-map-full">
        <iframe
          title="Localização Meireles Sede - Gandra"
          src="https://www.google.com/maps?q=Rua+D.+Afonso+Henriques,+Paredes,+4585-322+Gandra&output=embed"
          width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>

      <?php if ($sede): ?>
      <div class="marca-loja-card marca-loja-card-sede">
        <div class="marca-loja-ic" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <div class="marca-loja-info">
          <h3><?= htmlspecialchars($sede['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p><?= htmlspecialchars($sede['localizacao'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="marca-loja-meta">
            <span><?= htmlspecialchars($sede['contacto'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($sede['horario_funcionamento'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ===== HISTÓRIA ===== -->
  <section class="section section-alt" id="historia" aria-labelledby="historia-title">
    <div class="wrap">
      <div class="section-header">
        <div class="section-kicker">A nossa história</div>
        <h2 id="historia-title">Sete décadas a equipar cozinhas portuguesas</h2>
        <p>Explora os marcos que fizeram da Meireles uma referência nacional.</p>
      </div>

      <div class="marca-timeline">
        <div class="marca-timeline-nav" role="tablist" aria-label="Décadas da história Meireles">
          <button type="button" class="marca-timeline-btn is-active" data-era="1955" role="tab" aria-selected="true">1955</button>
          <button type="button" class="marca-timeline-btn" data-era="1970" role="tab" aria-selected="false">Anos 70</button>
          <button type="button" class="marca-timeline-btn" data-era="1990" role="tab" aria-selected="false">Anos 90</button>
          <button type="button" class="marca-timeline-btn" data-era="2010" role="tab" aria-selected="false">Anos 2010</button>
          <button type="button" class="marca-timeline-btn" data-era="hoje" role="tab" aria-selected="false">Hoje</button>
        </div>
        <div class="marca-timeline-track" aria-hidden="true"><span class="marca-timeline-dot"></span></div>

        <div class="marca-timeline-panels">
          <article class="marca-timeline-panel is-active" data-era-panel="1955">
            <span class="marca-timeline-year">1955</span>
            <h3>Uma oficina em Gandra</h3>
            <p>A Meireles nasce em Gandra, Paredes, do sonho de criar eletrodomésticos capazes de acompanhar o dia a dia das famílias portuguesas. Os primeiros fogões saem de uma pequena oficina, feitos à mão, um a um.</p>
          </article>
          <article class="marca-timeline-panel" data-era-panel="1970">
            <span class="marca-timeline-year">Anos 70</span>
            <h3>Do artesanato à produção em série</h3>
            <p>Com a procura a crescer, a Meireles investe em novas linhas de produção e amplia a fábrica. Nasce uma verdadeira cultura de qualidade portuguesa, reconhecida de norte a sul do país.</p>
          </article>
          <article class="marca-timeline-panel" data-era-panel="1990">
            <span class="marca-timeline-year">Anos 90</span>
            <h3>Modernização e expansão</h3>
            <p>Novas tecnologias de fabrico e a abertura das primeiras lojas próprias aproximam a marca dos clientes. A gama cresce: fogões, placas, fornos e exaustores passam a fazer parte de milhares de cozinhas.</p>
          </article>
          <article class="marca-timeline-panel" data-era-panel="2010">
            <span class="marca-timeline-year">Anos 2010</span>
            <h3>Foco no pós-venda</h3>
            <p>A Meireles reforça o compromisso com quem já é cliente: mais assistência técnica, mais peças originais disponíveis e garantias alargadas em toda a gama.</p>
          </article>
          <article class="marca-timeline-panel" data-era-panel="hoje">
            <span class="marca-timeline-year">Hoje</span>
            <h3>A Meireles Connect</h3>
            <p>Setenta anos depois, a promessa mantém-se — agora também em formato digital. A Meireles Connect junta assistência, peças, garantias e identificação de equipamentos por IA num único portal.</p>
          </article>
        </div>
      </div>

      <div class="marca-valores">
        <div class="marca-valor-card">
          <div class="marca-valor-head">
            <div class="marca-valor-ic" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/><circle cx="12" cy="12" r="9"/></svg>
            </div>
            <h3>Tradição</h3>
          </div>
          <p>Sete décadas de experiência a fabricar eletrodomésticos pensados para a cozinha portuguesa. Cada fogão que sai da nossa fábrica carrega o conhecimento acumulado por gerações de artesãos e engenheiros.</p>
        </div>
        <div class="marca-valor-card">
          <div class="marca-valor-head">
            <div class="marca-valor-ic" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3>Qualidade</h3>
          </div>
          <p>Materiais duráveis e controlo rigoroso em cada etapa de fabrico, para equipamentos que duram gerações e que continuamos a apoiar muito depois da compra.</p>
        </div>
        <div class="marca-valor-card">
          <div class="marca-valor-head">
            <div class="marca-valor-ic" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>
            </div>
            <h3>Portugalidade</h3>
          </div>
          <p>Produção nacional e orgulho nas nossas raízes, com equipas e lojas espalhadas por todo o país — da nossa sede em Gandra até Lisboa, Porto, Coimbra e Faro.</p>
        </div>
        <div class="marca-valor-card">
          <div class="marca-valor-head">
            <div class="marca-valor-ic" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.6.5.9 1.2.9 2v.3h6.2v-.3c0-.8.4-1.5.9-2A7 7 0 0 0 12 2z"/></svg>
            </div>
            <h3>Inovação</h3>
          </div>
          <p>Da assistência técnica à identificação de peças por IA — continuamos a evoluir com quem nos escolhe, sempre com a mesma atenção ao detalhe de sempre.</p>
        </div>
      </div>
    </div>
  </section>

</main>

<?php include '../includes/footer.php'; ?>

<script src="../JS/marca.js"></script>

</body>
</html>
