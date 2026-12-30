
function adicionarAoCarrinho(tipo, id, nome) {
  fetch('carrinho.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest',
    },
    body: `acao=adicionar&tipo=${encodeURIComponent(tipo)}&id=${encodeURIComponent(id)}`,
  })
    .then((res) => res.json())
    .then((dados) => {
      if (dados && dados.sucesso) {
        if (typeof toast === 'function') {
          toast(`Adicionado ao carrinho: ${nome}`);
        }
        const badge = document.querySelector('.cart-badge');
        const iconBtn = document.querySelector('a.icon-btn[href$="carrinho.php"]');
        if (badge) {
          badge.textContent = dados.total_itens;
        } else if (iconBtn && dados.total_itens > 0) {
          const span = document.createElement('span');
          span.className = 'cart-badge';
          span.textContent = dados.total_itens;
          iconBtn.appendChild(span);
        }
      } else if (typeof toast === 'function') {
        toast(dados && dados.erro ? dados.erro : 'Não foi possível adicionar o artigo ao carrinho.');
      }
    })
    .catch(() => {
      if (typeof toast === 'function') {
        toast('Não foi possível adicionar o artigo ao carrinho.');
      }
    });
}
