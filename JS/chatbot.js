const CHATBOT_API_URL = '/lsis1/meireles-connect-lsis1_grupo01/API/chatbot.php';

let chatbotAberto = false;
let chatbotHistorico = [];
let chatbotAEnviar = false;

function chatbotEl(id) {
  return document.getElementById(id);
}

function toggleChatbot() {
  const panel = chatbotEl('chatbotPanel');
  if (!panel) return;
  chatbotAberto = !chatbotAberto;
  const a11yWidget = document.getElementById('a11yWidget');
  if (chatbotAberto) {
    panel.removeAttribute('hidden');
    chatbotEl('chatInput') && chatbotEl('chatInput').focus();
    a11yWidget && a11yWidget.classList.add('a11y-widget--hidden-by-chat');
  } else {
    panel.setAttribute('hidden', '');
    a11yWidget && a11yWidget.classList.remove('a11y-widget--hidden-by-chat');
  }
}

async function sendChat() {
  if (chatbotAEnviar) return;
  const input = chatbotEl('chatInput');
  const msg = input.value.trim();
  if (!msg) return;

  appendChatMsg(msg, 'user');
  input.value = '';
  chatbotAEnviar = true;
  const typingEl = appendChatMsg('...', 'bot', true);

  try {
    const resposta = await fetch(CHATBOT_API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ mensagem: msg, historico: chatbotHistorico })
    });
    const dados = await resposta.json();
    typingEl.remove();

    if (dados.erro) {
      appendChatMsg(dados.erro, 'bot');
    } else {
      appendChatMsg(dados.resposta, 'bot');
      chatbotHistorico.push({ role: 'user', content: msg });
      chatbotHistorico.push({ role: 'assistant', content: dados.resposta });
    }
  } catch (e) {
    typingEl.remove();
    appendChatMsg('Não foi possível contactar o assistente virtual. Tenta novamente.', 'bot');
  } finally {
    chatbotAEnviar = false;
  }
}

function appendChatMsg(text, tipo, temporario) {
  const msgs = chatbotEl('chatMessages');
  if (!msgs) return null;
  const div = document.createElement('div');
  div.className = `chat-msg ${tipo}`;
  const bubble = document.createElement('div');
  bubble.className = 'msg-bubble';
  bubble.textContent = text;
  div.appendChild(bubble);
  msgs.appendChild(div);
  msgs.scrollTop = msgs.scrollHeight;
  return temporario ? div : div;
}

const chatbotInputEl = chatbotEl('chatInput');
if (chatbotInputEl) {
  chatbotInputEl.addEventListener('keydown', e => {
    if (e.key === 'Enter') sendChat();
  });
}
