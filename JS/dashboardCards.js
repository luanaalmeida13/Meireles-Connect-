
document.addEventListener('DOMContentLoaded', function () {
  var grids = document.querySelectorAll('.cat-dash-grid');
  if (!grids.length) return;

  grids.forEach(function (grid, gridIndex) {
    var storageKey = 'dashboard_layout_' + location.pathname + location.search + '_' + gridIndex;
    var cards = Array.prototype.slice.call(grid.querySelectorAll(':scope > .cat-dash-card'));
    if (!cards.length) return;

    function cardId(card, index) {
      var canvas = card.querySelector('canvas');
      return (canvas && canvas.id) ? canvas.id : ('card-' + index);
    }

    cards.forEach(function (card, index) {
      card.dataset.cardId = cardId(card, index);
      card.setAttribute('draggable', 'true');

      var toolbar = document.createElement('div');
      toolbar.className = 'cat-dash-card-toolbar';
      toolbar.innerHTML =
        '<button type="button" class="cat-dash-btn cat-dash-btn-drag" title="Arrastar para reordenar" aria-label="Arrastar para reordenar">' +
        '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.6"/><circle cx="15" cy="6" r="1.6"/><circle cx="9" cy="12" r="1.6"/><circle cx="15" cy="12" r="1.6"/><circle cx="9" cy="18" r="1.6"/><circle cx="15" cy="18" r="1.6"/></svg>' +
        '</button>' +
        '<button type="button" class="cat-dash-btn cat-dash-btn-star" title="Destacar gráfico" aria-label="Destacar gráfico">' +
        '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></svg>' +
        '</button>' +
        '<button type="button" class="cat-dash-btn cat-dash-btn-hide" title="Ocultar gráfico" aria-label="Ocultar gráfico">' +
        '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.8 21.8 0 0 1 5.06-6.06M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>' +
        '</button>';
      card.insertBefore(toolbar, card.firstChild);
    });


    var resetBtn = document.createElement('button');
    resetBtn.type = 'button';
    resetBtn.className = 'cat-dash-reset';
    resetBtn.textContent = 'Repor predefinições dos gráficos';
    grid.parentNode.insertBefore(resetBtn, grid);

    function getState() {
      try {
        return JSON.parse(localStorage.getItem(storageKey)) || {};
      } catch (e) {
        return {};
      }
    }

    function saveState(state) {
      localStorage.setItem(storageKey, JSON.stringify(state));
    }

    function currentOrder() {
      return Array.prototype.slice.call(grid.querySelectorAll(':scope > .cat-dash-card')).map(function (c) {
        return c.dataset.cardId;
      });
    }

    function applyState() {
      var state = getState();
      var hidden = state.hidden || [];
      var destacados = state.destacados || [];
      var order = state.order || [];

      if (order.length) {
        order.forEach(function (id) {
          var card = grid.querySelector('.cat-dash-card[data-card-id="' + CSS.escape(id) + '"]');
          if (card) grid.appendChild(card);
        });
      }

      cards.forEach(function (card) {
        var id = card.dataset.cardId;
        card.classList.toggle('cat-dash-card--oculto', hidden.indexOf(id) !== -1);
        card.classList.toggle('cat-dash-card--destacado', destacados.indexOf(id) !== -1);
        var starBtn = card.querySelector('.cat-dash-btn-star');
        if (starBtn) starBtn.classList.toggle('is-active', destacados.indexOf(id) !== -1);
      });
    }

    function toggleHidden(id) {
      var state = getState();
      state.hidden = state.hidden || [];
      var i = state.hidden.indexOf(id);
      if (i === -1) state.hidden.push(id); else state.hidden.splice(i, 1);
      saveState(state);
      applyState();
    }

    function toggleDestacado(id) {
      var state = getState();
      state.destacados = state.destacados || [];
      var i = state.destacados.indexOf(id);
      if (i === -1) state.destacados.push(id); else state.destacados.splice(i, 1);
      saveState(state);
      applyState();
    }

    function persistOrder() {
      var state = getState();
      state.order = currentOrder();
      saveState(state);
    }

    grid.addEventListener('click', function (e) {
      var hideBtn = e.target.closest('.cat-dash-btn-hide');
      var starBtn = e.target.closest('.cat-dash-btn-star');
      if (hideBtn) {
        e.preventDefault();
        toggleHidden(hideBtn.closest('.cat-dash-card').dataset.cardId);
      } else if (starBtn) {
        e.preventDefault();
        toggleDestacado(starBtn.closest('.cat-dash-card').dataset.cardId);
      }
    });

    resetBtn.addEventListener('click', function () {
      localStorage.removeItem(storageKey);
      cards.forEach(function (card, index) {
        grid.appendChild(card);
        card.classList.remove('cat-dash-card--oculto', 'cat-dash-card--destacado');
        var starBtn = card.querySelector('.cat-dash-btn-star');
        if (starBtn) starBtn.classList.remove('is-active');
      });
    });




    var draggedCard = null;

    function cartaoMaisProximo(x, y) {
      var candidatos = Array.prototype.slice.call(grid.querySelectorAll(':scope > .cat-dash-card'))
        .filter(function (c) { return c !== draggedCard; });

      var melhor = null;
      var melhorDistancia = Infinity;
      candidatos.forEach(function (c) {
        var rect = c.getBoundingClientRect();
        var centroX = rect.left + rect.width / 2;
        var centroY = rect.top + rect.height / 2;
        var distancia = Math.pow(x - centroX, 2) + Math.pow(y - centroY, 2);
        if (distancia < melhorDistancia) {
          melhorDistancia = distancia;
          melhor = { elemento: c, antes: x < centroX, rect: rect };
        }
      });
      return melhor;
    }

    grid.addEventListener('dragstart', function (e) {
      var card = e.target.closest('.cat-dash-card');
      if (!card) return;
      draggedCard = card;
      card.classList.add('cat-dash-card--a-arrastar');
      e.dataTransfer.effectAllowed = 'move';
      try { e.dataTransfer.setData('text/plain', card.dataset.cardId || ''); } catch (err) {}
    });

    grid.addEventListener('dragend', function () {
      if (draggedCard) draggedCard.classList.remove('cat-dash-card--a-arrastar');
      draggedCard = null;
      persistOrder();
    });

    grid.addEventListener('dragover', function (e) {
      e.preventDefault();
      if (!draggedCard) return;
      var alvo = cartaoMaisProximo(e.clientX, e.clientY);
      if (!alvo) return;
      grid.insertBefore(draggedCard, alvo.antes ? alvo.elemento : alvo.elemento.nextSibling);
    });

    grid.addEventListener('drop', function (e) {
      e.preventDefault();
    });

    applyState();
  });
});
