const inputFoto      = document.getElementById('fotoFatura');
const preview        = document.getElementById('previewFatura');
const formFatura      = document.getElementById('formFatura');
const btnLerFatura    = document.getElementById('btnLerFatura');
const alertaFatura    = document.getElementById('alertaFatura');
const alertaFaturaLista = document.getElementById('alertaFaturaLista');

const passoUpload     = document.getElementById('passoUpload');
const passoConfirmar  = document.getElementById('passoConfirmar');
const passoSucesso    = document.getElementById('passoSucesso');

const resumoModelo    = document.getElementById('resumoModelo');
const resumoData      = document.getElementById('resumoData');
const tokenFatura     = document.getElementById('tokenFatura');
const numeroSerieInput = document.getElementById('numero_de_serie');
const numeroSerieHint = document.getElementById('numeroSerieHint');

const formConfirmar   = document.getElementById('formConfirmar');
const btnConfirmarFatura = document.getElementById('btnConfirmarFatura');
const btnVoltarFatura = document.getElementById('btnVoltarFatura');
const alertaConfirmar = document.getElementById('alertaConfirmar');
const alertaConfirmarLista = document.getElementById('alertaConfirmarLista');

inputFoto.addEventListener('change', () => {
  const ficheiro = inputFoto.files[0];
  preview.hidden = !ficheiro;
  preview.textContent = ficheiro ? `Imagem selecionada: ${ficheiro.name}` : '';
});

formFatura.addEventListener('submit', async (evento) => {
  evento.preventDefault();

  const ficheiro = inputFoto.files[0];
  if (!ficheiro) return;

  esconderAlerta(alertaFatura, alertaFaturaLista);
  btnLerFatura.disabled = true;
  btnLerFatura.textContent = 'A ler fatura…';

  try {
    const formData = new FormData();
    formData.append('fatura', ficheiro);

    const resposta = await fetch('../API/garantias/extrair_fatura.php', {
      method: 'POST',
      body: formData,
    });
    const dados = await resposta.json();

    if (!dados.sucesso) {
      mostrarAlerta(alertaFatura, alertaFaturaLista, dados.erros || ['Não foi possível ler a fatura.']);
      return;
    }

    mostrarConfirmacao(dados);
  } catch (erro) {
    mostrarAlerta(alertaFatura, alertaFaturaLista, ['Não foi possível contactar o servidor. Tenta novamente.']);
  } finally {
    btnLerFatura.disabled = false;
    btnLerFatura.textContent = 'Ler fatura com IA';
  }
});

function mostrarConfirmacao(dados) {
  const info = dados.dados || {};

  resumoModelo.textContent = info.modelo || 'Modelo não identificado';
  resumoData.textContent = info.data_venda
    ? `Data de compra lida: ${info.data_venda}`
    : 'Data de compra não identificada';

  tokenFatura.value = dados.token;

  if (info.numero_de_serie) {
    numeroSerieInput.value = info.numero_de_serie;
    numeroSerieHint.textContent = 'Lido automaticamente da fatura — confirma que está correto.';
  } else {
    numeroSerieInput.value = '';
    numeroSerieHint.textContent = 'A IA não conseguiu ler o número de série; insere-o manualmente.';
  }

  passoUpload.hidden = true;
  passoConfirmar.hidden = false;
}

formConfirmar.addEventListener('submit', async (evento) => {
  evento.preventDefault();

  esconderAlerta(alertaConfirmar, alertaConfirmarLista);
  btnConfirmarFatura.disabled = true;
  btnConfirmarFatura.textContent = 'A ativar…';

  try {
    const formData = new FormData(formConfirmar);

    const resposta = await fetch('../API/garantias/confirmar_fatura.php', {
      method: 'POST',
      body: formData,
    });
    const dados = await resposta.json();

    if (!dados.sucesso) {
      mostrarAlerta(alertaConfirmar, alertaConfirmarLista, dados.erros || ['Não foi possível ativar a garantia.']);
      return;
    }

    passoConfirmar.hidden = true;
    passoSucesso.hidden = false;
  } catch (erro) {
    mostrarAlerta(alertaConfirmar, alertaConfirmarLista, ['Não foi possível contactar o servidor. Tenta novamente.']);
  } finally {
    btnConfirmarFatura.disabled = false;
    btnConfirmarFatura.textContent = 'Confirmar e ativar garantia';
  }
});

btnVoltarFatura.addEventListener('click', () => {
  passoConfirmar.hidden = true;
  passoUpload.hidden = false;
  formFatura.reset();
  preview.hidden = true;
});

function mostrarAlerta(container, lista, erros) {
  lista.innerHTML = erros.map((e) => `<li>${e}</li>`).join('');
  container.hidden = false;
}

function esconderAlerta(container, lista) {
  container.hidden = true;
  lista.innerHTML = '';
}
