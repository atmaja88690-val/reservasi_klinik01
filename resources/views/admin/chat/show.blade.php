@extends('layouts.admin')
@section('title', 'Chat dengan ' . $session->patient->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.chat.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width: 720px;">
    <div class="card-header d-flex align-items-center gap-2">
        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
             style="width:36px;height:36px;font-weight:700;font-size:16px;">
            {{ strtoupper(substr($session->patient->name ?? 'P', 0, 1)) }}
        </div>
        <div>
            <div class="fw-semibold">{{ $session->patient->name ?? '-' }}</div>
            <small class="text-muted">{{ $session->patient->email ?? '' }}</small>
        </div>
    </div>

    {{-- Chat messages --}}
    <div class="card-body p-3" id="chat-box"
         style="height:420px;overflow-y:auto;background:#f8f9fa;display:flex;flex-direction:column;gap:8px;">
        @foreach($messages as $msg)
            @php $isAdmin = $msg->sender->role === 'Admin'; @endphp
            <div class="d-flex {{ $isAdmin ? 'justify-content-end' : 'justify-content-start' }}"
                 data-msg-id="{{ $msg->id }}">
                <div class="px-3 py-2 rounded-3"
                     style="max-width:70%;background:{{ $isAdmin ? '#0077B6' : '#e9ecef' }};
                            color:{{ $isAdmin ? '#fff' : '#212529' }};">
                    @if(!$isAdmin)
                        <div style="font-size:11px;font-weight:600;color:#0077B6;margin-bottom:2px;">
                            {{ $msg->sender->name }}
                        </div>
                    @endif
                    <div>{{ $msg->content }}</div>
                    <div style="font-size:10px;opacity:.7;text-align:right;margin-top:2px;">
                        {{ $msg->created_at->format('H:i') }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Send form --}}
    <div class="card-footer p-2">
        <form method="POST" action="{{ route('admin.chat.send', $session->id) }}"
              id="send-form" class="d-flex gap-2">
            @csrf
            <input type="text" name="content" id="msg-input"
                   class="form-control" placeholder="Ketik balasan..."
                   autocomplete="off" required maxlength="1000">
            <button type="submit" class="btn btn-primary px-3">Kirim</button>
        </form>
    </div>
</div>

<script>
    const chatBox   = document.getElementById('chat-box');
    const sessionId = {{ $session->id }};
    const adminId   = {{ session('admin_user.id') }};

    // Scroll ke bawah
    function scrollBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
    scrollBottom();

    // Ambil last message id dari DOM
    function getLastId() {
        const items = chatBox.querySelectorAll('[data-msg-id]');
        if (!items.length) return 0;
        return parseInt(items[items.length - 1].dataset.msgId) || 0;
    }

    // Render bubble baru
    function renderBubble(msg) {
        const isAdmin = msg.sender_role === 'Admin';
        const wrap = document.createElement('div');
        wrap.className = 'd-flex ' + (isAdmin ? 'justify-content-end' : 'justify-content-start');
        wrap.dataset.msgId = msg.id;

        const time = new Date(msg.created_at);
        const hh   = String(time.getHours()).padStart(2,'0');
        const mm   = String(time.getMinutes()).padStart(2,'0');

        wrap.innerHTML = `
            <div class="px-3 py-2 rounded-3"
                 style="max-width:70%;background:${isAdmin ? '#0077B6' : '#e9ecef'};
                        color:${isAdmin ? '#fff' : '#212529'};">
                ${!isAdmin ? `<div style="font-size:11px;font-weight:600;color:#0077B6;margin-bottom:2px;">${msg.sender_name}</div>` : ''}
                <div>${msg.content}</div>
                <div style="font-size:10px;opacity:.7;text-align:right;margin-top:2px;">${hh}:${mm}</div>
            </div>`;
        chatBox.appendChild(wrap);
        scrollBottom();
    }

    // Polling setiap 2 detik
    setInterval(async () => {
        const after = getLastId();
        try {
            const res  = await fetch(`/admin/chat/${sessionId}/poll?after=${after}`);
            const json = await res.json();
            (json.data || []).forEach(renderBubble);
        } catch (_) {}
    }, 2000);

    // Submit form via fetch (tanpa reload halaman)
    document.getElementById('send-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const input   = document.getElementById('msg-input');
        const content = input.value.trim();
        if (!content) return;
        input.value = '';

        const form = e.target;
        const data = new FormData(form);
        data.set('content', content);

        try {
            await fetch(form.action, { method: 'POST', body: data });
        } catch (_) {}
    });
</script>
@endsection
