
function alternarFavorito(tipo, id, nome, botao) {
  fetch('favoritos.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest',
    },
    body: `acao=alternar&tipo=${encodeURIComponent(tipo)}&id=${encodeURIComponent(id)}`,
  })
    .then((res) => res.json())
    .then((dados) => {
      if (dados && dados.sucesso) {
        if (botao) {
          botao.classList.toggle('is-fav', dados.favorito);
          botao.setAttribute('aria-pressed', dados.favorito ? 'true' : 'false');
        }
        if (typeof toast === 'function') {
          toast(dados.favorito ? `Adicionado aos favoritos: ${nome}` : `Removido dos favoritos: ${nome}`);
        }
        const badge = document.querySelector('.fav-badge');
        const iconBtn = document.querySelector('a.icon-btn[href$="favoritos.php"]');
        if (badge) {
          if (dados.total_itens > 0) {
            badge.textContent = dados.total_itens;
          } else {
            badge.remove();
          }
        } else if (iconBtn && dados.total_itens > 0) {
          const span = document.createElement('span');
          span.className = 'cart-badge fav-badge';
          span.textContent = dados.total_itens;
          iconBtn.appendChild(span);
        }
      } else if (typeof toast === 'function') {
        toast('Tens de iniciar sessão como cliente para usar os favoritos.');
      }
    })
    .catch(() => {
      if (typeof toast === 'function') {
        toast('Não foi possível atualizar os favoritos.');
      }
    });
}
