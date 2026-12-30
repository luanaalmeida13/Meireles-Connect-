(function () {
  const botoes = document.querySelectorAll('.marca-timeline-btn');
  const paineis = document.querySelectorAll('.marca-timeline-panel');
  const dot = document.querySelector('.marca-timeline-dot');

  function moverDot(btn) {
    if (!dot) return;
    const index = Array.from(botoes).indexOf(btn);
    const percentagem = (index / (botoes.length - 1)) * 100;
    dot.style.left = percentagem + '%';
  }

  botoes.forEach(btn => {
    btn.addEventListener('click', () => {
      const era = btn.dataset.era;

      botoes.forEach(b => {
        b.classList.toggle('is-active', b === btn);
        b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
      });
      paineis.forEach(p => {
        p.classList.toggle('is-active', p.dataset.eraPanel === era);
      });
      moverDot(btn);
    });
  });

  const ativo = document.querySelector('.marca-timeline-btn.is-active');
  if (ativo) moverDot(ativo);
})();
