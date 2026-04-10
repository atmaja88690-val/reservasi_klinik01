<div class="chat-wrap">
    {{-- Auto-refresh messages every 2s when a session is open --}}
    @if ($selectedSessionId)
        <div wire:poll.2000ms></div>
    @endif

    {{-- Left: session list --}}
    <div class="chat-sessions">
        <div class="chat-sessions-header">
            💬 Sesi Chat ({{ $sessions->total() }})
        </div>

        @forelse ($sessions as $session)
            <div
                wire:click="selectSession({{ $session->id }})"
                class="session-item {{ $selectedSessionId === $session->id ? 'active' : '' }}"
            >
                <div class="session-name">{{ $session->patient->name ?? 'Pasien' }}</div>
                <div class="session-time">
                    {{ $session->messages_count }} pesan ·
                    {{ $session->updated_at->diffForHumans() }}
                </div>
            </div>
        @empty
            <div style="padding:20px; color:#94a3b8; font-size:13px; text-align:center;">
                Belum ada sesi chat dari pasien.
            </div>
        @endforelse

        @if ($sessions->hasPages())
            <div style="padding:8px 12px; font-size:12px;">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>

    {{-- Right: messages + input --}}
    <div class="chat-main">
        @if ($selectedSessionId)
            {{-- Messages --}}
            <div class="chat-messages" id="chat-messages-box">
                @forelse ($messages as $msg)
                    @php $isMe = $msg->sender_id == $adminId; @endphp
                    <div class="msg-bubble {{ $isMe ? 'me' : 'other' }}">
                        @if (!$isMe)
                            <div style="font-size:11px; font-weight:600; margin-bottom:3px; color:#475569;">
                                {{ $msg->sender->name ?? 'Pasien' }}
                            </div>
                        @endif
                        <div>{{ $msg->content }}</div>
                        <div class="msg-meta">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                @empty
                    <div style="text-align:center; color:#94a3b8; font-size:13px; margin-top:40px;">
                        Belum ada pesan dalam sesi ini.
                    </div>
                @endforelse
            </div>

            {{-- Input --}}
            <div class="chat-input">
                @error('newMessage')
                    <div style="color:red; font-size:12px; margin-bottom:4px; width:100%;">{{ $message }}</div>
                @enderror
                <form wire:submit.prevent="sendMessage" style="display:flex; gap:8px; width:100%;">
                    <input
                        wire:model="newMessage"
                        type="text"
                        placeholder="Tulis balasan..."
                        maxlength="1000"
                        autocomplete="off"
                    />
                    <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
                </form>
            </div>
        @else
            <div class="chat-empty">
                Pilih sesi chat di sebelah kiri untuk mulai membalas.
            </div>
        @endif
    </div>
</div>

{{-- Auto-scroll to bottom --}}
<script>
    document.addEventListener('livewire:updated', function () {
        const box = document.getElementById('chat-messages-box');
        if (box) box.scrollTop = box.scrollHeight;
    });
    window.addEventListener('load', function () {
        const box = document.getElementById('chat-messages-box');
        if (box) box.scrollTop = box.scrollHeight;
    });
</script>
