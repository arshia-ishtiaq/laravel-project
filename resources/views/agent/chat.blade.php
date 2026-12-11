<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat #{{ $chat->id }} – Stoneacre</title>
    <style>
        :root {
            --green: #1b7a33;
            --ink: #1c1f1d;
            --ink-soft: #5f6763;
            --line: #e3e6e4;
            --bg: #f4f5f4;
            --white: #fff;
            --radius: 16px;
            --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body { font-family: var(--font); background: var(--bg); display: flex; flex-direction: column; }

        /* Nav */
        .top-bar {
            background: #1c1f1d;
            color: #fff;
            padding: .75rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-shrink: 0;
        }
        .top-bar a { color: rgba(255,255,255,.7); text-decoration: none; font-size: .875rem; display: flex; align-items: center; gap: .3rem; }
        .top-bar a:hover { color: #fff; }
        .top-bar .sep { color: rgba(255,255,255,.3); }
        .top-bar .desk-badge { display: inline-block; padding: .15rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 700; text-transform: uppercase; background: rgba(255,255,255,.18); color: #fff; }
        .top-bar .customer-name { font-weight: 700; font-size: .95rem; }
        .top-bar .customer-email { font-size: .8rem; opacity: .6; margin-left: .25rem; }
        .top-bar .status-pill { padding: .15rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 700; text-transform: uppercase; }
        .status-pill.active  { background: #d1fae5; color: #065f46; }
        .status-pill.waiting { background: #fef3c7; color: #92400e; }
        .status-pill.closed  { background: #e5e7eb; color: #4b5563; }
        .top-bar .actions { margin-left: auto; display: flex; gap: .5rem; }
        .btn { display: inline-block; padding: .35rem .8rem; border-radius: 6px; font-size: .8rem; font-weight: 600; cursor: pointer; border: 0; text-decoration: none; white-space: nowrap; }
        .btn-close { background: #fee2e2; color: #991b1b; }
        .btn-close:hover { background: #fecaca; }
        .btn-back { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.25); }
        .btn-back:hover { background: rgba(255,255,255,.2); }

        /* Chat layout */
        .chat-wrap { flex: 1; display: flex; flex-direction: column; overflow: hidden; max-width: 760px; width: 100%; margin: 0 auto; padding: 1rem 1rem 0; }
        .thread { flex: 1; overflow-y: auto; padding-bottom: .5rem; display: flex; flex-direction: column; gap: .5rem; }
        .composer { flex-shrink: 0; display: flex; gap: .5rem; padding: .75rem 0 1rem; }
        .composer textarea {
            flex: 1; padding: .6rem .9rem; border: 1px solid var(--line); border-radius: var(--radius); font-family: var(--font); font-size: .9rem; resize: none; height: 46px; line-height: 1.4;
        }
        .composer textarea:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 2px rgba(27,122,51,.15); }
        .composer button {
            flex-shrink: 0; width: 46px; height: 46px; background: var(--green); border: 0; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;
        }
        .composer button:hover { background: #165c27; }
        .composer button svg { fill: #fff; }
        .composer textarea:disabled, .composer button:disabled { opacity: .4; cursor: not-allowed; }

        /* Message bubbles */
        .msg { display: flex; flex-direction: column; max-width: 72%; }
        .msg.them { align-self: flex-start; }
        .msg.me   { align-self: flex-end; }
        .bubble { padding: .55rem .85rem; border-radius: var(--radius); font-size: .9rem; line-height: 1.45; word-break: break-word; }
        .them .bubble { background: var(--white); color: var(--ink); border-bottom-left-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,.07); }
        .me   .bubble { background: var(--green); color: #fff; border-bottom-right-radius: 4px; }
        .msg-meta { font-size: .7rem; color: var(--ink-soft); margin-top: .2rem; }
        .them .msg-meta { text-align: left; }
        .me   .msg-meta { text-align: right; }

        /* System message */
        .sys { text-align: center; font-size: .78rem; color: var(--ink-soft); padding: .25rem 0; }

        /* Closed banner */
        .closed-banner { background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 8px; padding: .75rem 1rem; text-align: center; font-size: .875rem; color: #4b5563; margin-top: .5rem; }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="{{ route('dashboard') }}" class="btn btn-back">← Queue</a>
        <span class="sep">|</span>
        <span class="desk-badge">{{ $chat->desk->name }}</span>
        <span class="customer-name">{{ $chat->customer_name ?? 'Visitor' }}</span>
        @if($chat->customer_email)
            <span class="customer-email">{{ $chat->customer_email }}</span>
        @endif
        <span class="status-pill {{ $chat->status }}" id="status-pill">{{ ucfirst($chat->status) }}</span>
        <div class="actions">
            @if($chat->status === 'active')
                <form method="POST" action="{{ route('agent.chat.close', $chat) }}">
                    @csrf
                    <button type="submit" class="btn btn-close" onclick="return confirm('Close this chat?')">Close Chat</button>
                </form>
            @endif
        </div>
    </div>

    <div class="chat-wrap">
        <div class="thread" id="thread">
            @if($chat->messages->isEmpty())
                <div class="sys">No messages yet.</div>
            @else
                @foreach($chat->messages as $m)
                    <div class="msg {{ $m->sender_type === 'customer' ? 'them' : 'me' }}">
                        <div class="bubble">{{ $m->message }}</div>
                        <div class="msg-meta">
                            {{ $m->sender_type === 'customer' ? ($chat->customer_name ?? 'Customer') : 'You' }}
                            · {{ $m->created_at->format('H:i') }}
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="composer" id="composer">
            <textarea id="msg-input" placeholder="{{ $chat->status === 'active' ? 'Type a reply…' : 'Chat is not active' }}"
                {{ $chat->status !== 'active' ? 'disabled' : '' }}></textarea>
            <button id="send-btn" {{ $chat->status !== 'active' ? 'disabled' : '' }}>
                <svg width="20" height="20" viewBox="0 0 24 24"><path d="M2 21l21-9L2 3v7l15 2-15 2z"/></svg>
            </button>
        </div>

        @if($chat->status === 'closed')
            <div class="closed-banner">This chat has been closed.</div>
        @endif
    </div>

    <script>
    (function () {
        var CHAT_ID   = {{ $chat->id }};
        var CSRF      = document.querySelector('meta[name="csrf-token"]').content;
        var lastId    = {{ $chat->messages->max('id') ?? 0 }};
        var status    = '{{ $chat->status }}';
        var thread    = document.getElementById('thread');
        var input     = document.getElementById('msg-input');
        var sendBtn   = document.getElementById('send-btn');
        var statusPill = document.getElementById('status-pill');

        function scrollBottom() {
            thread.scrollTop = thread.scrollHeight;
        }
        scrollBottom();

        function addBubble(text, time, side) {
            var msg = document.createElement('div');
            msg.className = 'msg ' + side;
            msg.innerHTML = '<div class="bubble">' + esc(text) + '</div>'
                          + '<div class="msg-meta">' + (side === 'them' ? 'Customer' : 'You') + ' · ' + time + '</div>';
            thread.appendChild(msg);
            scrollBottom();
        }

        function esc(s) {
            return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
        }

        function addSys(text) {
            var el = document.createElement('div');
            el.className = 'sys';
            el.textContent = text;
            thread.appendChild(el);
            scrollBottom();
        }

        function setDisabled(val) {
            input.disabled = val;
            sendBtn.disabled = val;
            input.placeholder = val ? 'Chat is closed' : 'Type a reply…';
        }

        // Send message
        function sendMsg() {
            var text = input.value.trim();
            if (!text || status !== 'active') return;
            input.value = '';
            input.style.height = '46px';

            fetch('/agent/chats/' + CHAT_ID + '/messages', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ message: text }),
            })
            .then(r => r.json())
            .then(data => {
                addBubble(text, data.created_at, 'me');
            });
        }

        sendBtn.addEventListener('click', sendMsg);
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMsg(); }
        });
        input.addEventListener('input', function () {
            this.style.height = '46px';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // Poll for customer messages
        function doPoll() {
            fetch('/agent/chats/' + CHAT_ID + '/poll?since=' + lastId, {
                headers: { 'X-CSRF-TOKEN': CSRF }
            })
            .then(r => r.json())
            .then(data => {
                data.messages.forEach(function (m) {
                    addBubble(m.message, m.created_at, 'them');
                    if (m.id > lastId) lastId = m.id;
                });

                if (data.status !== status) {
                    status = data.status;
                    statusPill.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                    statusPill.className = 'status-pill ' + status;
                    if (status === 'closed') {
                        setDisabled(true);
                        addSys('The customer has ended this chat.');
                    }
                }

                if (status !== 'closed') {
                    setTimeout(doPoll, 3000);
                }
            })
            .catch(function () {
                setTimeout(doPoll, 5000);
            });
        }

        if (status === 'active') {
            setTimeout(doPoll, 3000);
        }
    })();
    </script>
</body>
</html>
