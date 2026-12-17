(() => {
  const box = document.getElementById('chatMessages');
  const form = document.getElementById('chatForm');
  const body = document.getElementById('chatBody');
  const typingEl = document.getElementById('chatTyping');
  const typingNames = document.getElementById('chatTypingNames');
  const emojiBtn = document.getElementById('emojiBtn');
  const emojiHost = document.getElementById('emojiHost');

  if (!box || !form) return;

  const POLL_MS = 5000;
  const TYPING_DEBOUNCE_MS = 1800;
  let lastId = parseInt(box.dataset.last || '0', 10);
  let polling = false;
  let pollTimer = null;
  let typingTimer = null;
  let lastTypingSent = 0;
  let emojiPicker = null;
  let emojiLoaded = false;

  const scrollBottom = () => {
    box.scrollTop = box.scrollHeight;
  };
  scrollBottom();

  const appendMessage = (m) => {
    if (box.querySelector(`[data-id="${m.id}"]`)) return;
    const row = document.createElement('div');
    row.className = `chat-message-stack ${m.mine ? 'mine' : ''}`;
    row.dataset.id = m.id;
    const safeBody = (m.body || '').replace(/</g, '&lt;').replace(/\n/g, '<br>');
    row.innerHTML = m.mine
      ? `<div class="chat-bubble chat-bubble-v2"><div class="chat-text">${safeBody}</div></div>`
      : `<img src="${m.avatar}" class="chat-avatar chat-avatar-v2" alt=""><div class="chat-bubble chat-bubble-v2"><div class="chat-meta-v2">${m.user_name}</div><div class="chat-text">${safeBody}</div></div>`;
    box.appendChild(row);
    scrollBottom();
  };

  const poll = async () => {
    if (polling || document.hidden) return;
    polling = true;
    const url = `${box.dataset.poll}?after=${lastId}&typing=1`;
    try {
      const res = await fetch(url, {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
        cache: 'no-store',
      });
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
    } catch (_) {
      /* ignore transient network errors */
    } finally {
      polling = false;
    }
  };

  const schedulePoll = () => {
    clearInterval(pollTimer);
    if (document.hidden) return;
    poll();
    pollTimer = setInterval(poll, POLL_MS);
  };

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      clearInterval(pollTimer);
      pollTimer = null;
    } else {
      schedulePoll();
    }
  });

  schedulePoll();

  body?.addEventListener('input', () => {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
      const now = Date.now();
      if (document.hidden || now - lastTypingSent < TYPING_DEBOUNCE_MS) return;
      lastTypingSent = now;
      fetch(box.dataset.typing, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
          Accept: 'application/json',
        },
        credentials: 'same-origin',
      }).catch(() => {});
    }, 700);
  });

  form.addEventListener('submit', async (e) => {
    if (form.dataset.ajax !== '1') return;
    e.preventDefault();
    const text = (body?.value || '').trim();
    if (!text) return;

    const submitBtn = form.querySelector('[type="submit"]');
    if (submitBtn) submitBtn.disabled = true;

    try {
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
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  });

  const ensureEmojiPicker = async () => {
    if (emojiLoaded || !emojiHost) return;
    emojiLoaded = true;
    await import('https://cdn.jsdelivr.net/npm/emoji-picker-element@1.21.3/index.js');
    emojiPicker = document.createElement('emoji-picker');
    emojiPicker.id = 'emojiPicker';
    emojiPicker.className = 'd-none mt-2';
    emojiHost.appendChild(emojiPicker);
    emojiPicker.addEventListener('emoji-click', (event) => {
      const emoji = event.detail.unicode;
      const start = body.selectionStart;
      const end = body.selectionEnd;
      body.value = body.value.slice(0, start) + emoji + body.value.slice(end);
      body.focus();
      body.selectionStart = body.selectionEnd = start + emoji.length;
      body.dispatchEvent(new Event('input'));
    });
  };

  emojiBtn?.addEventListener('click', async () => {
    await ensureEmojiPicker();
    emojiPicker?.classList.toggle('d-none');
  });
})();
