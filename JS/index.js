
'use strict';

const CATS = [
  { label: 'Fogões',     count: '14 modelos', img: 'img/cat-fogoes.jpg',     ic: '<path d="M12 2a4 4 0 0 0-1 7.9V12a3 3 0 0 0 6 0V9.9A4 4 0 0 0 12 2z"/>' },
  { label: 'Placas',     count: '18 modelos', img: 'img/cat-placas.jpg',     ic: '<path d="M13 2L3 14h9l-1 8 10-12h-9z"/>' },
  { label: 'Fornos',     count: '11 modelos', img: 'img/cat-fornos.jpg',     ic: '<path d="M14 4v6M10 4v6M4 4h16v16H4zM4 10h16"/>' },
  { label: 'Exaustores', count: '9 modelos',  img: 'img/cat-exaustores.jpg', ic: '<path d="M9.6 4.6A2 2 0 1 1 11 8H2M12.6 19.4A2 2 0 1 0 14 16H2M17.6 7.8A2 2 0 1 1 19 11H2"/>' },
  { label: 'M. Lavar',   count: '7 modelos',  img: 'img/cat-mlavar.jpg',     ic: '<rect x="3" y="2" width="18" height="20" rx="2"/><circle cx="12" cy="13" r="5"/><path d="M7 6h.01M11 6h.01"/>' }
];

const SERVICES = [
  {
    t: 'Análise de sinistro', featured: true,
    d: 'Em caso de incêndio, inundação ou acidente, um especialista avalia o equipamento e determina se há reparação ou substituição.',
    ic: '<path d="M10.3 3.3 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.3a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
    href: 'pages/sinistro.php'
  },
  {
    t: 'Serviços ao domicílio',
    d: 'Montagem, reparação dentro e fora da garantia — mesmo que tenhas comprado o equipamento noutra loja.',
    ic: '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
    href: 'pages/assistencia.php'
  },
  {
    t: 'Extensão de garantia',
    d: 'Estende a garantia do teu equipamento pelo site e prolonga a tua tranquilidade até 5 anos.',
    ic: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
    pill: { cls: 'serv-pill-limited', t: 'Vagas limitadas' },
    href: 'pages/extender_garantia.php'
  },
  {
    t: 'Sugestões',
    d: 'Tens uma ideia para melhorar o portal ou os nossos produtos? Envia a tua sugestão à equipa Meireles. Para utilizadores registados.',
    ic: '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2zM22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
    pill: { cls: 'serv-pill-lock', t: 'Requer registo' },
    href: 'pages/sugestoes.php'
  },
  {
    t: 'Peças originais e compatíveis',
    d: 'Encontra a peça original Meireles ou alternativas de marca branca, sempre claramente identificadas.',
    ic: '<circle cx="12" cy="12" r="3"/><path d="M12 1v6m0 10v6m4.2-13.2 4.2-4.2M3.6 20.4l4.2-4.2m0-8.4L3.6 3.6m12.6 12.6 4.2 4.2"/>',
    href: 'pages/catalogo.php?tab=pecas'
  },
  {
    t: 'Acompanhar reparação',
    d: 'Segue o estado do teu pedido de assistência em tempo real, da abertura à conclusão.',
    ic: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    href: 'pages/assistencia.php'
  }
];

const FAQ = [
  { c: 'Garantias',        q: 'Como ativo a garantia do meu equipamento?',              a: 'Entra na tua área de cliente, vai a "Garantias" e insere o número de série e a fatura de compra. Podes também usar a ferramenta de leitura automática de fatura com IA — a ativação é imediata.' },
  { c: 'Garantias',        q: 'Posso estender a garantia para além dos 3 anos?',         a: 'Sim. A extensão de garantia está disponível no site, sujeita a vagas limitadas por equipamento. Consulta a secção de serviços para estender até 5 anos.' },
  { c: 'Assistência',      q: 'Como abro um pedido de assistência técnica?',             a: 'Podes abrir um pedido pelo formulário de contacto, indicando o modelo e descrevendo o problema. Usa o assistente virtual para receber sugestões antes de abrir o pedido.' },
  { c: 'Assistência',      q: 'Fazem reparações de equipamentos comprados noutra loja?', a: 'Sim. Os serviços ao domicílio (montagem e reparação) estão disponíveis mesmo para equipamentos não comprados diretamente à Meireles.' },
  { c: 'Encomendas',       q: 'Como sei o estado da minha encomenda ou reparação?',     a: 'Na tua área de cliente, em "As minhas assistências" ou "Encomendas", acompanhas cada passo em tempo real, da abertura à entrega em casa.' },
  { c: 'Peças',            q: 'Como encontro a peça certa se não sei o modelo?',         a: 'Usa a ferramenta "Identificar peça por foto" com IA, ou insere o número de série na secção de peças para veres tudo o que é compatível.' },
  { c: 'Peças',            q: 'As peças são originais Meireles?',                        a: 'Sim. Indicamos sempre claramente se a peça é original Meireles ou uma alternativa compatível de marca branca. A qualidade de ambas é garantida.' },
  { c: 'Sustentabilidade', q: 'Como funciona a recolha do equipamento antigo?',          a: 'Na compra de um equipamento Meireles novo, podemos recolher o teu equipamento antigo em casa sem custo adicional. Basta indicá-lo no formulário de encomenda ou contactar-nos.' }
];

const $ = id => document.getElementById(id);
const svgI = (inner, s = 20) =>
  `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${inner}</svg>`;

let toastTimer;
function toast(msg) {
  $('toastMsg').textContent = msg;
  const t = $('toast');
  t.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove('show'), 2800);
}

function loc(selector) {
  const el = document.querySelector(selector);
  if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

(function initHeader() {
  const header    = document.getElementById('header');
  const hamburger = document.getElementById('hamburger');
  const menu      = document.getElementById('mobileMenu');
  if (!header || !hamburger || !menu) return;

  window.addEventListener('scroll', () => {
    header.style.boxShadow = window.scrollY > 10
      ? '0 4px 20px rgba(22,37,47,.12)'
      : 'none';
  }, { passive: true });

  hamburger.addEventListener('click', () => {
    const open = hamburger.classList.toggle('open');
    hamburger.setAttribute('aria-expanded', open);
    menu.hidden = !open;
  });

  menu.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      hamburger.classList.remove('open');
      hamburger.setAttribute('aria-expanded', 'false');
      menu.hidden = true;
    });
  });
})();

(function renderCats() {
  const grid = $('catGrid');
  if (!grid) return;
  grid.innerHTML = CATS.map(c => `
    <a class="cat-item" href="pages/catalogo.php?tab=produtos&categoria=${encodeURIComponent(c.label)}" role="listitem"
       aria-label="${c.label} — ${c.count}">
      <img src="${c.img}" alt="" aria-hidden="true">
      <div class="cat-item-body">
        <div class="cat-item-ic">${svgI(c.ic, 15)}</div>
        <div class="cat-item-name">${c.label}</div>
        <div class="cat-item-count">${c.count}</div>
      </div>
    </a>
  `).join('');
})();

(async function renderProds() {
  const grid = $('prodGrid');
  if (!grid) return;
  try {
    const resposta = await fetch('API/produtos/mais_procurados.php?limite=4');
    const produtos = await resposta.json();
    grid.innerHTML = produtos.map(p => `
      <a class="prod-card" href="pages/produto.php?id=${encodeURIComponent(p.id)}" role="listitem"
         aria-label="${p.nome} — ${p.preco_unitario} €">
        <div class="prod-img">
          <img src="${p.foto || ''}" alt="${p.nome}">
        </div>
        <div class="prod-body">
          <div class="prod-name">${p.nome}</div>
          <div class="prod-foot">
            <span class="prod-price">${Number(p.preco_unitario).toFixed(0)} €</span>
            <span class="prod-rec">${svgI('<path d="M20 6L9 17l-5-5"/>', 13)} + acessórios</span>
          </div>
        </div>
      </a>
    `).join('');
  } catch (e) {
    grid.innerHTML = '';
  }
})();

(function renderServs() {
  const grid = $('servGrid');
  if (!grid) return;
  grid.innerHTML = SERVICES.map(s => `
    <a class="serv-card ${s.featured ? 'featured' : ''}"
       href="${s.href}" role="listitem"
       aria-label="${s.t}">
      ${s.pill ? `<span class="serv-pill ${s.pill.cls}">${s.pill.t}</span>` : ''}
      <div class="serv-ic">${svgI(s.ic, 24)}</div>
      <h3>${s.t}</h3>
      <p>${s.d}</p>
      <span class="serv-go">
        Saber mais
        ${svgI('<path d="M5 12h14M12 5l7 7-7 7"/>', 15)}
      </span>
    </a>
  `).join('');
})();

const FAQ_CATS = ['Todas', ...new Set(FAQ.map(f => f.c))];
let activeFaqCat = 'Todas';

function renderFaqCats() {
  $('faqCats').innerHTML = FAQ_CATS.map(c =>
    `<button class="faq-cat-btn ${c === activeFaqCat ? 'active' : ''}"
             onclick="setFaqCat('${c}')"
             aria-pressed="${c === activeFaqCat}"
             role="listitem">${c}</button>`
  ).join('');
}

function setFaqCat(c) {
  activeFaqCat = c;
  renderFaqCats();
  filterFaq();
}

function renderFaqList(list) {
  $('faqList').innerHTML = list.length
    ? list.map((f, i) => `
        <div class="faq-item" id="faq-${i}">
          <button class="faq-q-btn" onclick="toggleFaq(${i})" aria-expanded="false" aria-controls="faq-a-${i}">
            ${f.q}
            <span class="faq-chev" aria-hidden="true">
              ${svgI('<path d="M6 9l6 6 6-6"/>', 18)}
            </span>
          </button>
          <div class="faq-a-wrap" id="faq-a-${i}" role="region">
            <div class="faq-a-inner">${f.a}</div>
          </div>
        </div>
      `).join('')
    : `<p style="text-align:center;color:var(--muted-fg);padding:24px">
         Sem resultados. Tenta outra pesquisa ou
         <a href="#contactos" style="color:var(--primary);font-weight:600">contacta-nos</a>.
       </p>`;
}

function toggleFaq(i) {
  const item = $(`faq-${i}`);
  const btn  = item.querySelector('.faq-q-btn');
  const open = item.classList.toggle('open');
  btn.setAttribute('aria-expanded', open);
}

function filterFaq() {
  const q = ($('faqSearch').value || '').toLowerCase().trim();
  const filtered = FAQ.filter(f =>
    (activeFaqCat === 'Todas' || f.c === activeFaqCat) &&
    (f.q.toLowerCase().includes(q) || f.a.toLowerCase().includes(q))
  );
  renderFaqList(filtered);
}

renderFaqCats();
renderFaqList(FAQ);

function toggleAssuntoOutro(select) {
  const outro = document.getElementById('cf-type-outro');
  const assunto = document.getElementById('cf-assunto');
  if (select.value === 'Outro') {
    outro.hidden = false;
    outro.required = true;
    assunto.value = outro.value.trim();
  } else {
    outro.hidden = true;
    outro.required = false;
    assunto.value = select.value;
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const outro = document.getElementById('cf-type-outro');
  if (outro) {
    outro.addEventListener('input', () => {
      document.getElementById('cf-assunto').value = outro.value.trim();
    });
  }
});

function abrirUpload(inputId) {
  document.getElementById(inputId).click();
}

function previewIdentificar(input) {
  const file = input.files[0];
  if (!file) return;
  const resultado = $('resultadoIdentificar');
  resultado.hidden = false;
  resultado.innerHTML = `
    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:rgba(255,255,255,.7)">
      ${svgI('<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>', 14)}
      Imagem carregada: ${file.name}
    </div>`;
  $('btnIdentificar').disabled = false;
}

async function identificarModelo() {
  const ficheiro = $('fotoIdentificar').files[0];
  if (!ficheiro) { toast('Carrega uma fotografia primeiro.'); return; }

  const resultado = $('resultadoIdentificar');
  resultado.hidden = false;
  resultado.innerHTML = `
    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:rgba(255,255,255,.7)">
      ${svgI('<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>', 14)}
      A analisar imagem…
    </div>`;
  $('btnIdentificar').disabled = true;

  try {
    const formData = new FormData();
    formData.append('imagem', ficheiro);
    const aiApiUrl = window.AI_API_URL || 'http://localhost:8000';
    const resposta = await fetch(`${aiApiUrl}/identificar`, { method: 'POST', body: formData });
    if (!resposta.ok) throw new Error('Resposta inválida');
    const dados = await resposta.json();
    resultado.innerHTML = `
      <div style="background:rgba(255,255,255,.1);border-radius:10px;padding:14px;display:flex;flex-direction:column;gap:6px">
        <div style="font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.5)">Modelo identificado</div>
        <div style="font-family:'Poppins';font-weight:700;font-size:1rem;color:#fff">${dados.modelo || 'Não identificado'}</div>
        <div style="font-size:12px;color:rgba(255,255,255,.55)">Confiança: ${((dados.confianca || 0) * 100).toFixed(1)}%</div>
      </div>`;
  } catch (err) {
    console.warn('Backend não disponível — modo demo:', err);
    resultado.innerHTML = `
      <div style="background:rgba(255,255,255,.1);border-radius:10px;padding:14px;display:flex;flex-direction:column;gap:6px">
        <div style="font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.5)">Modelo identificado (demo)</div>
        <div style="font-family:'Poppins';font-weight:700;font-size:1rem;color:#fff">Meireles G601X</div>
        <div style="font-size:12px;color:rgba(255,255,255,.55)">Confiança: 94,3%</div>
        <div style="font-size:11px;color:rgba(255,179,0,.8);margin-top:4px">⚠ Resultado de demonstração — backend não conectado</div>
      </div>`;
  } finally {
    $('btnIdentificar').disabled = false;
  }
}


document.querySelectorAll('[tabindex="0"][onclick], .casa-add, .cat-item').forEach(el => {
  el.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      el.click();
    }
  });
});

(function initAnimations() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const style = document.createElement('style');
  style.textContent = `
    .anim-in { opacity: 0; transform: translateY(24px); transition: opacity .5s ease, transform .5s ease; }
    .anim-in.visible { opacity: 1; transform: translateY(0); }
  `;
  document.head.appendChild(style);

  const targets = document.querySelectorAll(
    '.serv-card, .cat-item, .prod-card, .ai-tool-card, .casa-card, .promo-card, .rec-card, .channel-card'
  );
  targets.forEach((el, i) => {
    el.classList.add('anim-in');
    el.style.transitionDelay = `${(i % 6) * 60}ms`;
  });

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  targets.forEach(el => observer.observe(el));
})();