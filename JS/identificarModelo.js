const inputFoto    = document.getElementById('fotoIdentificar');
const preview      = document.getElementById('previewIdentificar');
const form         = document.getElementById('formIdentificar');
const btnSubmit    = document.getElementById('btnIdentificar');
const resultado    = document.getElementById('resultadoIdentificar');
const alerta       = document.getElementById('alertaIdentificar');
const alertaLista  = document.getElementById('alertaIdentificarLista');

inputFoto.addEventListener('change', () => {
  const ficheiro = inputFoto.files[0];
  preview.hidden = !ficheiro;
  preview.textContent = ficheiro ? `Imagem selecionada: ${ficheiro.name}` : '';
});

form.addEventListener('submit', async (evento) => {
  evento.preventDefault();

  const ficheiro = inputFoto.files[0];
  if (!ficheiro) return;

  esconderAlerta();
  resultado.hidden = true;
  btnSubmit.disabled = true;
  btnSubmit.textContent = 'A identificar…';

  try {
    const formData = new FormData();
    formData.append('foto', ficheiro);

    const resposta = await fetch('../API/identificacaoIa/identificar.php', {
      method: 'POST',
      body: formData,
    });
    const dados = await resposta.json();

    if (!dados.sucesso) {
      mostrarAlerta(dados.erros || ['Não foi possível identificar o modelo.']);
      return;
    }

    mostrarResultado(dados);
  } catch (erro) {
    mostrarAlerta(['Não foi possível contactar o servidor. Tenta novamente.']);
  } finally {
    btnSubmit.disabled = false;
    btnSubmit.textContent = 'Identificar modelo';
  }
});

function mostrarAlerta(erros) {
  alertaLista.innerHTML = erros.map((e) => `<li>${e}</li>`).join('');
  alerta.hidden = false;
}

function esconderAlerta() {
  alerta.hidden = true;
  alertaLista.innerHTML = '';
}

function mostrarResultado(dados) {
  const confiancaPct = ((dados.confianca || 0) * 100).toFixed(1);

  let html = `
    <div class="identificar-resultado__modelo">
      <span class="label">Modelo identificado</span>
      <span class="nome">${dados.modelo}</span>
      <span class="confianca">Confiança: ${confiancaPct}%</span>
    </div>`;

  if (dados.produto) {
    html += `<h3>Peças compatíveis</h3>`;
    if (dados.pecas && dados.pecas.length > 0) {
      html += `<div class="identificar-pecas">`;
      html += dados.pecas.map((peca) => `
        <div class="identificar-peca">
          <div>
            <div class="nome">${peca.nome}</div>
            <div class="ref">Ref. ${peca.referencia}</div>
          </div>
          <div class="preco">${Number(peca.preco).toFixed(2)} €</div>
        </div>`).join('');
      html += `</div>`;
    } else {
      html += `<p class="identificar-sem-pecas">Ainda não há peças associadas a este modelo.</p>`;
    }
  } else {
    html += `<p class="identificar-sem-pecas">Não encontrámos este modelo no nosso catálogo.</p>`;
  }

  resultado.innerHTML = html;
  resultado.hidden = false;
}
