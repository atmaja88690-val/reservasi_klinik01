<?php

namespace App\Livewire;

use App\Events\NewMessage;
use App\Models\ChatSession;
use App\Models\Message;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ChatPanel extends Component
{
    use WithPagination;

    public ?int $selectedSessionId = null;
    public string $newMessage = '';
    public int $lastMessageId = 0;

    // Poll every 2 seconds when a session is selected
    protected function getListeners(): array
    {
        return [];
    }

    public function selectSession(int $sessionId): void
    {
        $this->selectedSessionId = $sessionId;
        $this->newMessage = '';
        $this->lastMessageId = 0;
    }

    public function sendMessage(): void
    {
        $this->validate(['newMessage' => 'required|max:1000']);

        $session = ChatSession::findOrFail($this->selectedSessionId);

        $message = Message::create([
            'chat_session_id' => $session->id,
            'sender_id'       => session('admin_user.id'),
            'recipient_id'    => $session->patient_id,
            'content'         => $this->newMessage,
        ]);

        $message->load('sender');

        try {
            broadcast(new NewMessage($message));
        } catch (\Throwable) {
            // Reverb not running — message still saved
        }

        $this->reset('newMessage');
    }

    public function render()
    {
        $sessions = ChatSession::with(['patient'])
            ->withCount('messages')
            ->orderByDesc('updated_at')
            ->paginate(20);

        $messages = $this->selectedSessionId
            ? Message::with('sender:id,name,role')
                ->where('chat_session_id', $this->selectedSessionId)
                ->orderBy('created_at')
                ->get()
            : collect();

        $adminId = session('admin_user.id');

        return view('livewire.chat-panel', compact('sessions', 'messages', 'adminId'))
            ->layout('layouts.admin');
    }
}
