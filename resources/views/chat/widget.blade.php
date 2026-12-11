<!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Stoneacre Live Chat</title>
<style>
:root{
  --green:#1b7a33;--green-dark:#145c27;--green-tint:#e6f3ea;
  --ink:#1c1f1d;--ink-soft:#5f6763;--line:#e3e6e4;--bg:#f4f5f4;--white:#fff;
  --radius:18px;
  --font:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
*{box-sizing:border-box}
html,body{margin:0;height:100%}
body{font-family:var(--font);background:#dcdedc;color:var(--ink);-webkit-font-smoothing:antialiased}

/* Site mockup – desktop background only */
.site{display:none;position:fixed;inset:0;background:linear-gradient(#fff 0 60px,#eee 60px);pointer-events:none;z-index:0}
.site .bar{height:60px;display:flex;align-items:center;justify-content:space-between;padding:0 28px;border-bottom:1px solid #ddd}
.site .logo{font-weight:900;font-size:22px;letter-spacing:-.5px}
.site .logo b{color:var(--green)}
.site .hero{height:300px;background:#2b2f2c;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:28px;text-align:center;padding:0 30px}
.site .hero span{color:#6cc04a}
.site .cards{display:flex;gap:14px;padding:22px 28px}
.site .cards .card{flex:1;height:150px;background:#fff;border-radius:10px;border:1px solid #ddd}

/* Launcher – desktop only */
.launcher{position:fixed;right:20px;bottom:20px;display:none;align-items:center;gap:10px;background:var(--green);color:#fff;border:0;border-radius:999px;padding:12px 18px 12px 14px;font:600 15px var(--font);cursor:pointer;box-shadow:0 8px 24px rgba(27,122,51,.4);z-index:30}
.launcher svg{width:22px;height:22px}
.launcher .dot{width:9px;height:9px;border-radius:50%;background:#6cf27b;box-shadow:0 0 0 2px var(--green)}

/* Chat panel – fullscreen on mobile */
.chat{position:fixed;inset:0;display:flex;flex-direction:column;background:var(--bg);z-index:20}

/* Header */
.chat-header{display:flex;align-items:center;gap:12px;padding:52px 12px 12px;background:var(--green);color:#fff;flex-shrink:0}
.chat-header .avatar{width:40px;height:40px;border-radius:50%;background:#fff;display:grid;place-items:center;font-weight:800;color:var(--green);position:relative;flex-shrink:0;overflow:hidden}
.chat-header .avatar::after{content:"";position:absolute;right:1px;bottom:1px;width:10px;height:10px;border-radius:50%;background:#5ee36f;border:2px solid var(--green)}
.chat-header .who{flex:1;min-width:0;line-height:1.2}
.chat-header .name{font-weight:700;font-size:16px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.chat-header .status{font-size:12.5px;opacity:.85;margin-top:2px}
.icon-btn{width:36px;height:36px;border:0;background:transparent;color:inherit;border-radius:50%;display:grid;place-items:center;cursor:pointer}
.icon-btn:hover{background:rgba(255,255,255,.15)}
.icon-btn svg{width:22px;height:22px}
.icon-btn:focus-visible,.send:focus-visible,.chip:focus-visible{outline:2px solid #fff;outline-offset:2px}

/* Thread */
.thread{flex:1;overflow-y:auto;padding:14px 12px 8px;display:flex;flex-direction:column;gap:2px;scroll-behavior:smooth}
.thread::-webkit-scrollbar{width:0}
.day{align-self:center;font-size:11.5px;color:var(--ink-soft);margin:6px 0 10px}
.sys{align-self:center;font-size:12px;color:var(--ink-soft);background:#e9ebe9;padding:5px 12px;border-radius:999px;margin:8px 0}

/* Messages */
.msg{display:flex;align-items:flex-end;gap:8px;max-width:82%;animation:pop .18s ease}
.msg.them{align-self:flex-start}
.msg.me{align-self:flex-end;flex-direction:row-reverse}
.msg .av{width:26px;height:26px;border-radius:50%;flex-shrink:0;background:#c9cec9;overflow:hidden;visibility:hidden}
.msg.show-av .av{visibility:visible}
.bubble{padding:9px 13px;font-size:15px;line-height:1.35;border-radius:var(--radius);word-wrap:break-word}
.them .bubble{background:var(--white);color:var(--ink);border-bottom-left-radius:6px;box-shadow:0 1px 1px rgba(0,0,0,.05)}
.me .bubble{background:var(--green);color:#fff;border-bottom-right-radius:6px}
.msg.cont.them .bubble{border-top-left-radius:6px}
.msg.cont.me .bubble{border-top-right-radius:6px}
.msg.cont{margin-top:0}
.msg:not(.cont){margin-top:10px}
.meta{align-self:flex-end;font-size:11px;color:var(--ink-soft);margin:3px 4px 0}
.meta.left{align-self:flex-start}
.meta .tick{color:var(--green);font-weight:700}

/* Typing indicator */
.typing .bubble{display:flex;gap:4px;padding:12px 14px}
.typing i{width:7px;height:7px;border-radius:50%;background:#a6ada8;animation:blink 1.2s infinite}
.typing i:nth-child(2){animation-delay:.2s}
.typing i:nth-child(3){animation-delay:.4s}

/* Chips */
.chips{display:flex;flex-wrap:wrap;gap:8px;margin:8px 0 4px 34px;max-width:85%;animation:pop .2s ease}
.chip{font:500 14px var(--font);color:var(--green);background:var(--white);border:1.5px solid var(--green);border-radius:999px;padding:8px 14px;cursor:pointer}
.chip:hover{background:var(--green-tint)}

/* OOH leave-message card (bubble in thread, matches prototype .req) */
.req{margin:8px 0 0 34px;width:82%;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.08);animation:pop .2s ease}
.req .head{display:flex;align-items:center;gap:8px;padding:12px 14px 6px;font-weight:700;font-size:14px}
.req .head svg{width:20px;height:20px;color:var(--green);flex-shrink:0}
.req .hint{padding:0 14px 10px;font-size:12.5px;color:var(--ink-soft)}
.req label{display:block;padding:0 14px 10px;font-size:12px;color:var(--ink-soft)}
.req input,.req textarea{display:block;width:100%;margin-top:4px;font:15px var(--font);padding:9px 10px;border:1px solid var(--line);border-radius:10px;background:#fafbfa;color:var(--ink)}
.req textarea{resize:none;height:72px}
.req input:focus,.req textarea:focus{outline:2px solid var(--green);border-color:transparent}
.req .submit{display:block;width:calc(100% - 28px);margin:4px 14px 14px;font:600 15px var(--font);padding:11px;border:0;border-radius:12px;background:var(--green);color:#fff;cursor:pointer}
.req .submit:disabled{opacity:.4}
.req.done{opacity:.6;pointer-events:none}

/* Composer */
.composer{flex-shrink:0;display:flex;align-items:flex-end;gap:8px;padding:8px 10px 22px;background:var(--white);border-top:1px solid var(--line)}
.composer .icon-btn{color:var(--ink-soft);width:38px;height:38px}
.composer .field{flex:1;background:var(--bg);border-radius:20px;display:flex;align-items:flex-end;padding:4px 6px 4px 14px;min-height:38px}
.composer textarea{flex:1;border:0;background:transparent;resize:none;font:15px var(--font);line-height:1.35;padding:6px 0;max-height:110px;outline:0;color:var(--ink)}
.composer textarea:disabled{opacity:.5;cursor:not-allowed}
.send{width:36px;height:36px;border-radius:50%;border:0;background:var(--green);color:#fff;display:grid;place-items:center;cursor:pointer;flex-shrink:0;transition:transform .12s,opacity .15s}
.send:disabled{opacity:.35;cursor:default}
.send:not(:disabled):active{transform:scale(.92)}
.send svg{width:18px;height:18px;margin-left:2px}

/* Menu */
.menu{position:absolute;top:96px;right:10px;background:#fff;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.2);padding:6px;display:none;z-index:30;min-width:220px}
.menu.open{display:block}
.menu button{display:flex;align-items:center;gap:10px;width:100%;text-align:left;border:0;background:none;font:14px var(--font);padding:10px 12px;border-radius:8px;cursor:pointer;color:var(--ink)}
.menu button:hover{background:var(--bg)}
.menu button svg{width:18px;height:18px;flex-shrink:0}
.menu .tag{margin-left:auto;font-size:10.5px;background:#eee;color:#666;padding:2px 6px;border-radius:4px}

/* Footer */
.foot{font-size:11px;color:var(--ink-soft);text-align:center;padding:0 0 6px;background:#fff}

/* Keyframes */
@keyframes pop{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
@keyframes blink{0%,80%,100%{opacity:.3}40%{opacity:1}}

/* Desktop overrides */
@media(min-width:768px){
  .site{display:block}
  .launcher{display:flex}
  .chat{inset:auto;right:20px;bottom:20px;width:380px;height:640px;max-height:calc(100vh - 40px);border-radius:16px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.28);transform-origin:bottom right;transition:transform .2s ease,opacity .2s ease}
  .chat.chat-hidden{transform:scale(.9);opacity:0;pointer-events:none;visibility:hidden}
  .chat-header{padding-top:14px}
  .composer{padding-bottom:8px}
  .foot{padding-bottom:6px}
  .menu{top:56px}
}

@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
@media(max-width:430px){body{background:var(--bg)}}
</style>
</head>
<body>

<!-- Desktop site mockup (background only) -->
<div class="site">
  <div class="bar">
    <div class="logo">St<b>one</b>acre</div>
    <div style="font-size:13px;border:1px solid #ccc;padding:6px 12px;border-radius:4px">Menu ≡</div>
  </div>
  <div class="hero">YOUR <span>NUMBER ONE</span> DESTINATION<br>FOR NEW &amp; USED CARS</div>
  <div class="cards">
    <div class="card"></div><div class="card"></div><div class="card"></div><div class="card"></div>
  </div>
</div>

<!-- Desktop launcher button -->
<button class="launcher" id="launcher" aria-label="Open chat" style="display:none">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a8 8 0 0 1-8 8H7l-4 3V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/></svg>
  Chat with us <span class="dot"></span>
</button>

<!-- Chat widget -->
<section class="chat" id="chat" aria-label="Live chat">
  <header class="chat-header">
    <button class="icon-btn" id="btnBack" aria-label="Minimise">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <div class="avatar" id="hdrAvatar">S</div>
    <div class="who">
      <div class="name" id="hdrName">Stoneacre</div>
      <div class="status" id="hdrStatus">Usually replies in under a minute</div>
    </div>
    <button class="icon-btn" id="btnMenu" aria-label="More options">
      <svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
    </button>
  </header>

  <div class="menu" id="menu" role="menu">
    <button role="menuitem" id="miWhatsApp">
      <svg viewBox="0 0 24 24" fill="#25D366"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.3.5-.4.5c-.2.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1.1 2.2 1.4 2.5 1.5.3.2.5.1.7-.1l.9-1.1c.2-.3.4-.2.7-.1l2 .9c.3.2.5.2.6.4 0 .1 0 .7-.2 1.2z"/></svg>
      Continue on WhatsApp <span class="tag">Coming soon</span>
    </button>
    <button role="menuitem" id="miEmail">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
      Email me this chat
    </button>
    <button role="menuitem" id="miEnd">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
      End chat
    </button>
  </div>

  <div class="thread" id="thread" aria-live="polite"></div>

  <footer class="composer" id="composer">
    <button class="icon-btn" aria-label="Attachment (coming soon)" disabled style="opacity:.4">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
    </button>
    <div class="field">
      <textarea id="input" rows="1" placeholder="Message…" aria-label="Message" disabled></textarea>
    </div>
    <button class="send" id="send" aria-label="Send" disabled>
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M2 21l21-9L2 3v7l15 2-15 2z"/></svg>
    </button>
  </footer>
  <div class="foot">Live chat, powered by humans</div>
</section>

<script>
(function () {
  'use strict';

  var CSRF    = document.querySelector('meta[name="csrf-token"]').content;
  var IS_OPEN = {{ $isOpen ? 'true' : 'false' }};

  var thread   = document.getElementById('thread');
  var input    = document.getElementById('input');
  var sendBtn  = document.getElementById('send');
  var hdrName  = document.getElementById('hdrName');
  var hdrStatus= document.getElementById('hdrStatus');
  var hdrAvatar= document.getElementById('hdrAvatar');
  var menu     = document.getElementById('menu');
  var chatEl   = document.getElementById('chat');
  var launcher = document.getElementById('launcher');

  var st = { chatId:null, token:null, lastId:0, agent:null, polling:false };
  var lastSide = null, lastGroupAt = 0;

  // ---- Utilities ----

  function nowStr() {
    return new Date().toLocaleTimeString('en-GB', { hour:'2-digit', minute:'2-digit' });
  }

  function scroll() { thread.scrollTop = thread.scrollHeight; }

  function wait(ms) { return new Promise(function(r){ setTimeout(r, ms); }); }

  function addDay(label) {
    var d = document.createElement('div');
    d.className = 'day'; d.textContent = label;
    thread.appendChild(d);
  }

  function addSys(text) {
    var d = document.createElement('div');
    d.className = 'sys'; d.textContent = text;
    thread.appendChild(d); scroll();
  }

  function addMsg(side, text, time) {
    var cont = lastSide === side && (Date.now() - lastGroupAt) < 60000;
    var m = document.createElement('div');
    m.className = 'msg ' + side + (cont ? ' cont' : '');

    var av = document.createElement('div'); av.className = 'av';
    var b  = document.createElement('div'); b.className  = 'bubble'; b.textContent = text;
    m.append(av, b);
    thread.appendChild(m);

    if (side === 'them') {
      thread.querySelectorAll('.msg.them').forEach(function(x){ x.classList.remove('show-av'); });
      m.classList.add('show-av');
    }

    thread.querySelectorAll('.meta.' + side).forEach(function(x){ x.remove(); });
    var meta = document.createElement('div');
    meta.className = 'meta ' + side + (side === 'them' ? ' left' : '');
    var t = time || nowStr();
    meta.innerHTML = side === 'me'
      ? t + ' <span class="tick">✓✓</span>'
      : (st.agent ? st.agent.name + ' · ' : '') + t;
    thread.appendChild(meta);

    lastSide = side; lastGroupAt = Date.now(); scroll();
  }

  function say(text) {
    return new Promise(function(resolve) {
      var prev = hdrStatus.textContent;
      hdrStatus.textContent = 'typing…'; hdrStatus.style.fontStyle = 'italic';

      var t = document.createElement('div');
      t.className = 'msg them typing show-av';
      t.innerHTML = '<div class="av"></div><div class="bubble"><i></i><i></i><i></i></div>';
      thread.appendChild(t); scroll();

      var delay = Math.min(3000, 800 + text.length * 30);
      setTimeout(function() {
        t.remove();
        hdrStatus.textContent = prev; hdrStatus.style.fontStyle = '';
        addMsg('them', text);
        resolve();
      }, delay);
    });
  }

  function showChips(items, onPick) {
    var wrap = document.createElement('div'); wrap.className = 'chips';
    items.forEach(function(label) {
      var c = document.createElement('button'); c.className = 'chip'; c.textContent = label;
      c.onclick = function() { wrap.remove(); addMsg('me', label); onPick(label); };
      wrap.appendChild(c);
    });
    thread.appendChild(wrap); scroll();
  }

  // ---- API ----

  function post(url, data) {
    return fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify(data)
    }).then(function(r) {
      if (!r.ok) throw new Error(r.status);
      return r.json();
    });
  }

  function get(url) {
    return fetch(url).then(function(r) {
      if (!r.ok) throw new Error(r.status);
      return r.json();
    });
  }

  // ---- Chat flow ----

  function init() {
    thread.innerHTML = ''; lastSide = null;
    addDay('Today');

    if (!IS_OPEN) {
      hdrStatus.textContent = 'Leave us a message';
    }

    say(IS_OPEN
      ? 'Hi 👋 Welcome to Stoneacre. What can we help with?'
      : 'Hi 👋 Our team are unavailable right now — we\'re open 9am–5pm. Select a department and leave us a message.'
    ).then(function() {
      showChips(['Sales', 'Service', 'Bodyshop'], selectDesk);
    });
  }

  function selectDesk(desk) {
    addSys(IS_OPEN
      ? 'Connecting you to the ' + desk + ' team…'
      : 'Routing your message to the ' + desk + ' team…');

    post('{{ route("chat.start") }}', { desk: desk })
      .then(function(data) {
        st.chatId = data.chat_id;
        st.token  = data.token;

        if (data.out_of_hours) {
          showOohForm(desk);
        } else {
          hdrStatus.textContent = 'Connecting you now…';
          input.disabled = false;
          input.focus();
          startPolling();
        }
      })
      .catch(function() {
        addSys('Something went wrong. Please refresh and try again.');
      });
  }

  function showOohForm(desk) {
    var composer = document.getElementById('composer');
    var foot     = document.querySelector('.foot');

    composer.style.display = 'none';
    foot.style.display     = 'none';

    var c = document.createElement('div'); c.className = 'req';
    c.innerHTML =
      '<div class="head">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>' +
        'Leave a message for the ' + desk + ' team' +
      '</div>' +
      '<div class="hint">We\'ll get back to you during working hours (9am–5pm).</div>' +
      '<label>Name<input name="ooh-name" type="text" autocomplete="name" placeholder="Your name"></label>' +
      '<label>Email<input name="ooh-email" type="email" autocomplete="email" placeholder="your@email.com"></label>' +
      '<label>Message<textarea name="ooh-msg" placeholder="How can we help?"></textarea></label>' +
      '<button class="submit" disabled>Send message</button>';

    var btn    = c.querySelector('.submit');
    var nameIn = c.querySelector('[name="ooh-name"]');
    var emailIn= c.querySelector('[name="ooh-email"]');
    var msgIn  = c.querySelector('[name="ooh-msg"]');

    function check() {
      btn.disabled = !(nameIn.value.trim() && emailIn.value.trim() && msgIn.value.trim());
    }
    [nameIn, emailIn, msgIn].forEach(function(el){ el.addEventListener('input', check); });

    btn.onclick = function() {
      btn.disabled = true; btn.textContent = 'Sending…';
      post('/chat/' + st.chatId + '/leave-message', {
        token:   st.token,
        name:    nameIn.value.trim(),
        email:   emailIn.value.trim(),
        message: msgIn.value.trim()
      }).then(function() {
        c.classList.add('done'); btn.textContent = 'Message sent ✓';
        foot.style.display = '';
        addSys('Message received — we\'ll be in touch.');
      }).catch(function() {
        btn.disabled = false; btn.textContent = 'Send message';
        addSys('Something went wrong. Please try again.');
      });
    };

    thread.appendChild(c);
    scroll();
    setTimeout(function() { nameIn.focus(); }, 50);
  }

  // ---- Polling ----

  function startPolling() {
    st.polling = true;
    setTimeout(doPoll, 3000);
  }

  function doPoll() {
    if (!st.polling) return;

    get('/chat/' + st.chatId + '/poll?since=' + st.lastId + '&token=' + encodeURIComponent(st.token))
      .then(function(data) {
        // Agent joined
        if (data.agent && !st.agent) {
          st.agent = data.agent;
          hdrName.textContent   = data.agent.name;
          hdrStatus.textContent = 'Online';
          hdrAvatar.textContent = data.agent.name.charAt(0).toUpperCase();
          addSys(data.agent.name + ' joined the chat');
        }

        // New messages from agent
        data.messages.forEach(function(msg) {
          addMsg('them', msg.message, msg.created_at);
          if (msg.id > st.lastId) st.lastId = msg.id;
        });

        // Chat closed by agent
        if (data.status === 'closed') {
          st.polling = false;
          input.disabled = true; sendBtn.disabled = true;
          addSys('Chat ended. Thanks for chatting with Stoneacre.');
          return;
        }

        if (st.polling) setTimeout(doPoll, 3000);
      })
      .catch(function() {
        // Network error – retry
        if (st.polling) setTimeout(doPoll, 3000);
      });
  }

  // ---- Send message ----

  function sendMsg() {
    var v = input.value.trim();
    if (!v || !st.chatId) return;
    addMsg('me', v);
    input.value = ''; input.style.height = 'auto'; sendBtn.disabled = true;
    post('/chat/' + st.chatId + '/messages', { message: v, token: st.token })
      .catch(function(){});
  }

  sendBtn.addEventListener('click', sendMsg);
  input.addEventListener('input', function() {
    sendBtn.disabled = !input.value.trim();
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 110) + 'px';
  });
  input.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMsg(); }
  });

  // ---- Desktop launcher ----

  var initialized = false;

  function openChat() {
    chatEl.classList.remove('chat-hidden');
    launcher.style.display = 'none';
    if (!initialized) { initialized = true; init(); }
  }

  if (window.innerWidth < 768) {
    init();
  } else {
    chatEl.classList.add('chat-hidden');
    launcher.style.display = 'flex';
    launcher.addEventListener('click', openChat);
  }

  document.getElementById('btnBack').addEventListener('click', function() {
    if (window.innerWidth >= 768) {
      chatEl.classList.add('chat-hidden');
      launcher.style.display = 'flex';
    }
  });

  // ---- Menu ----

  document.getElementById('btnMenu').addEventListener('click', function(e) {
    e.stopPropagation(); menu.classList.toggle('open');
  });
  document.addEventListener('click', function() { menu.classList.remove('open'); });

  document.getElementById('miEnd').addEventListener('click', function() {
    menu.classList.remove('open');
    st.polling = false; input.disabled = true; sendBtn.disabled = true;
    addSys('Chat ended. Thanks for chatting with Stoneacre.');
    if (st.chatId) {
      post('/chat/' + st.chatId + '/end', { token: st.token }).catch(function(){});
    }
  });

  document.getElementById('miEmail').addEventListener('click', function() {
    addSys('Transcript will be emailed when the chat ends.');
    menu.classList.remove('open');
  });

  document.getElementById('miWhatsApp').addEventListener('click', function() {
    addSys('WhatsApp handover — coming soon.');
    menu.classList.remove('open');
  });

})();
</script>
</body>
</html>
