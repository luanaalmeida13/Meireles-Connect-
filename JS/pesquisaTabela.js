(function () {
  var DIACRITICOS = new RegExp('[̀-ͯ]', 'g');

  function normalizar(texto) {
    return (texto || '').normalize('NFD').replace(DIACRITICOS, '').toLowerCase();
  }

  function ativarPesquisa(wrap) {
    const tabela = wrap.querySelector('table.adm-table');
    const tbody = tabela ? tabela.querySelector('tbody') : null;
    if (!tabela || !tbody) return;

    const linhas = Array.from(tbody.querySelectorAll('tr'));
    if (linhas.length === 0) return;

    const campo = document.createElement('input');
    campo.type = 'search';
    campo.className = 'adm-input-pesquisa';
    campo.placeholder = 'Pesquisar...';
    campo.setAttribute('aria-label', 'Pesquisar na tabela');
    wrap.parentNode.insertBefore(campo, wrap);

    campo.addEventListener('input', () => {
      const termo = normalizar(campo.value.trim());
      linhas.forEach((linha) => {
        const texto = normalizar(linha.textContent);
        linha.style.display = !termo || texto.includes(termo) ? '' : 'none';
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.adm-table-wrap:not(.sem-pesquisa)').forEach(ativarPesquisa);
  });
})();
