<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $sessions = ChatSession::with(['patient'])
            ->withCount('chatMessages')
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('admin.chat.index', compact('sessions'));
    }

    public function show(int $sessionId)
    {
        $session = ChatSession::with(['patient', 'admin'])->findOrFail($sessionId);

        $messages = $session->chatMessages()
            ->with('sender:id,name,role')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.chat.show', compact('session', 'messages'));
    }

    public function send(Request $request, int $sessionId)
    {
        $request->validate(['content' => 'required|string|max:1000']);

        $session = ChatSession::findOrFail($sessionId);

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_id'       => session('admin_user.id'),
            'content'         => $request->content,
        ]);

        // Update session timestamp agar muncul di atas list
        $session->touch();

        return redirect()->back()->with('success', 'Pesan terkirim.');
    }

    /**
     * Polling endpoint untuk admin — ambil pesan baru setelah ID tertentu.
     */
    public function poll(Request $request, int $sessionId)
    {
        $session = ChatSession::findOrFail($sessionId);

        $query = $session->chatMessages()
            ->with('sender:id,name,role')
            ->orderBy('created_at', 'asc');

        if ($request->has('after')) {
            $query->where('id', '>', (int) $request->after);
        }

        $messages = $query->get()->map(fn ($m) => [
            'id'          => $m->id,
            'sender_id'   => $m->sender_id,
            'sender_name' => $m->sender->name ?? '',
            'sender_role' => $m->sender->role ?? '',
            'content'     => $m->content,
            'created_at'  => $m->created_at->toISOString(),
        ]);

        return response()->json(['data' => $messages]);
    }
}
