(function(){
  const container = document.getElementById('chatbot-container');
  if (!container) return;
  const box = document.createElement('div');
  box.className = 'chatbot-box';
  box.innerHTML = `
    <button class="chatbot-toggle">💬 Chat</button>
    <div class="chatbot-panel hidden">
      <div class="chatbot-header">Assistant</div>
      <div class="chatbot-body" id="cb-body"></div>
      <div class="chatbot-input">
        <input id="cb-input" type="text" placeholder="Ask something..." />
        <button id="cb-send">Send</button>
      </div>
    </div>`;
  container.appendChild(box);

  const toggle = box.querySelector('.chatbot-toggle');
  const panel = box.querySelector('.chatbot-panel');
  const body = box.querySelector('#cb-body');
  const input = box.querySelector('#cb-input');
  const send = box.querySelector('#cb-send');

  toggle.addEventListener('click', ()=> panel.classList.toggle('hidden'));
  send.addEventListener('click', ask);
  input.addEventListener('keydown', e=>{ if(e.key==='Enter') ask(); });

  function addMsg(text, cls){ const d = document.createElement('div'); d.className='msg ' + cls; d.textContent=text; body.appendChild(d); body.scrollTop=body.scrollHeight; }
  function ask(){
    const q = input.value.trim(); if(!q) return;
    addMsg(q, 'me'); input.value='';
    const fd = new FormData(); fd.append('q', q);
    fetch('chatbot.php', {method:'POST', body:fd}).then(r=>r.json()).then(j=> addMsg(j.answer, 'bot')).catch(()=> addMsg('Sorry, something went wrong.', 'bot'));
  }
})();