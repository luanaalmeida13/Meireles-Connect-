(function () {
  function abrirZoom(canvasOrigem) {
    const chart = typeof Chart !== 'undefined' ? Chart.getChart(canvasOrigem) : null;
    if (!chart) return;

    const titulo = canvasOrigem.closest('.cat-dash-card')?.querySelector('h3')?.textContent ?? '';

    const overlay = document.createElement('div');
    overlay.className = 'grafico-zoom-overlay';
    overlay.innerHTML = `
      <div class="grafico-zoom-box" role="dialog" aria-modal="true" aria-label="${titulo.replace(/"/g, '&quot;')}">
        <button type="button" class="grafico-zoom-close" aria-label="Fechar">&times;</button>
        <h3>${titulo}</h3>
        <div class="grafico-zoom-canvas-wrap"><canvas></canvas></div>
      </div>`;
    document.body.appendChild(overlay);

    const canvasGrande = overlay.querySelector('canvas');
    const opcoes = Object.assign({}, chart.config.options, { responsive: true, maintainAspectRatio: false });
    const graficoGrande = new Chart(canvasGrande, {
      type: chart.config.type,
      data: chart.config.data,
      options: opcoes,
    });

    function fechar() {
      graficoGrande.destroy();
      overlay.remove();
      document.removeEventListener('keydown', aoPressionarTecla);
    }
    function aoPressionarTecla(e) {
      if (e.key === 'Escape') fechar();
    }

    overlay.querySelector('.grafico-zoom-close').addEventListener('click', fechar);
    overlay.addEventListener('click', (e) => { if (e.target === overlay) fechar(); });
    document.addEventListener('keydown', aoPressionarTecla);
  }

  function ligarZoomAosGraficos() {
    document.querySelectorAll('.cat-dash-card canvas').forEach((canvas) => {
      if (canvas.dataset.zoomLigado) return;
      canvas.dataset.zoomLigado = '1';
      canvas.setAttribute('tabindex', '0');
      canvas.setAttribute('role', 'button');
      canvas.setAttribute('aria-label', 'Ampliar gráfico');
      canvas.addEventListener('click', () => abrirZoom(canvas));
      canvas.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          abrirZoom(canvas);
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', ligarZoomAosGraficos);
  } else {
    ligarZoomAosGraficos();
  }
})();
