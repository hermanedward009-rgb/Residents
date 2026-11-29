(() => {
  const box = document.getElementById('chatMessages');
  const form = document.getElementById('chatForm');
  const body = document.getElementById('chatBody');
  const typingEl = document.getElementById('chatTyping');
  const typingNames = document.getElementById('chatTypingNames');
  const emojiBtn = document.getElementById('emojiBtn');
  const emojiPicker = document.getElementById('emojiPicker');

  if (!box || !form) return;

  const scrollBottom = () => {
    box.scrollTop = box.scrollHeight;
  };
  scrollBottom();

  const appendMessage = (m) => {
    if (box.querySelector(`[data-id="${m.id}"]`)) return;
    const row = document.createElement('div');
    row.className = `chat-bubble-row ${m.mine ? 'mine' : ''}`;
    row.dataset.id = m.id;
    const safeBody = (m.body || '').replace(/</g, '&lt;').replace(/\n/g, '<br>');
    row.innerHTML = m.mine
      ? `<div class="chat-bubble"><div class="chat-text">${safeBody}</div></div>`
      : `<img src="${m.avatar}" class="chat-avatar" alt=""><div class="chat-bubble"><div class="chat-meta">${m.user_name}</div><div class="chat-text">${safeBody}</div></div>`;
    box.appendChild(row);
    scrollBottom();
  };

  let lastId = parseInt(box.dataset.last || '0', 10);

  const poll = async () => {
    const url = `${box.dataset.poll}?after=${lastId}`;
    try {
      const res = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
      if (!res.ok) return;
      const data = await res.json();
      (data.messages || []).forEach((m) => {
        lastId = Math.max(lastId, m.id);
        appendMessage(m);
      });
      if (data.typing && data.typing.length && typingEl) {
        typingNames.textContent = data.typing.join(', ');
        typingEl.classList.remove('d-none');
      } else if (typingEl) {
        typingEl.classList.add('d-none');
      }
    } catch (_) { /* ignore */ }
  };

  setInterval(poll, 2500);

  let typingTimer;
  body?.addEventListener('input', () => {
    clearTimeout(typingTimer);
    fetch(box.dataset.typing, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        Accept: 'application/json',
      },
      credentials: 'same-origin',
    }).catch(() => {});
    typingTimer = setTimeout(() => {}, 4000);
  });

  form.addEventListener('submit', async (e) => {
    if (form.dataset.ajax !== '1') return;
    e.preventDefault();
    const fd = new FormData(form);
    const res = await fetch(form.action, {
      method: 'POST',
      body: fd,
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin',
    });
    if (!res.ok) return;
    const data = await res.json();
    if (data.message) {
      lastId = Math.max(lastId, data.message.id);
      appendMessage(data.message);
      body.value = '';
    }
  });

  emojiBtn?.addEventListener('click', () => emojiPicker?.classList.toggle('d-none'));
  emojiPicker?.addEventListener('emoji-click', (event) => {
    const emoji = event.detail.unicode;
    const start = body.selectionStart;
    const end = body.selectionEnd;
    body.value = body.value.slice(0, start) + emoji + body.value.slice(end);
    body.focus();
    body.selectionStart = body.selectionEnd = start + emoji.length;
    body.dispatchEvent(new Event('input'));
  });
})();