
document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('mapa-encomenda');
  if (!el || typeof L === 'undefined') return;

  const lojaLat = parseFloat(el.dataset.lojaLat);
  const lojaLng = parseFloat(el.dataset.lojaLng);
  const clienteLat = parseFloat(el.dataset.clienteLat);
  const clienteLng = parseFloat(el.dataset.clienteLng);
  const inicio = new Date(el.dataset.inicio).getTime();
  const chegada = new Date(el.dataset.chegada).getTime();

  const map = L.map(el, { scrollWheelZoom: false }).setView(
    [(lojaLat + clienteLat) / 2, (lojaLng + clienteLng) / 2],
    9
  );
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 18,
  }).addTo(map);

  const lojaIcon = L.divIcon({ className: 'mapa-icone-loja', html: '🏬', iconSize: [26, 26] });
  const clienteIcon = L.divIcon({ className: 'mapa-icone-cliente', html: '📍', iconSize: [26, 26] });
  const vanIcon = L.divIcon({ className: 'mapa-icone-van', html: '🚚', iconSize: [28, 28] });

  L.marker([lojaLat, lojaLng], { icon: lojaIcon }).addTo(map);
  L.marker([clienteLat, clienteLng], { icon: clienteIcon }).addTo(map);

  const linha = L.polyline(
    [
      [lojaLat, lojaLng],
      [clienteLat, clienteLng],
    ],
    { color: '#d62828', weight: 4, dashArray: '8 6' }
  ).addTo(map);
  map.fitBounds(linha.getBounds(), { padding: [30, 30] });

  const vanMarker = L.marker([lojaLat, lojaLng], { icon: vanIcon }).addTo(map);

  const interpolar = (a, b, t) => a + (b - a) * t;

  function atualizar() {
    const agora = Date.now();
    let fracao = (agora - inicio) / (chegada - inicio);
    fracao = Math.max(0, Math.min(1, fracao));

    vanMarker.setLatLng([interpolar(lojaLat, clienteLat, fracao), interpolar(lojaLng, clienteLng, fracao)]);

    const chegadaEl = document.getElementById('enc-mapa-chegada');
    if (chegadaEl) {
      chegadaEl.textContent = new Date(chegada).toLocaleString('pt-PT', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
      });
    }

    const contagemEl = document.getElementById('enc-mapa-contagem');
    if (contagemEl) {
      const restanteMs = chegada - agora;
      if (restanteMs <= 0) {
        contagemEl.textContent = 'A chegar a qualquer momento';
      } else {
        const horas = Math.floor(restanteMs / 3600000);
        const minutos = Math.floor((restanteMs % 3600000) / 60000);
        contagemEl.textContent = horas > 0 ? `${horas}h ${minutos}min` : `${minutos}min`;
      }
    }
  }

  atualizar();
  setInterval(atualizar, 30000);
});
