<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * POST /api/chat/initiate
     * Pasien memulai sesi chat — reuse sesi yang sudah ada.
     */
    public function initiate(Request $request): JsonResponse
    {
        $admin = User::where('role', 'Admin')->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Tidak ada admin yang tersedia.',
            ], 422);
        }

        $session = ChatSession::firstOrCreate([
            'patient_id' => $request->user()->id,
            'admin_id'   => $admin->id,
        ]);

        return response()->json([
            'session_id' => $session->id,
            'admin_name' => $admin->name,
        ], 201);
    }

    /**
     * GET /api/chat/{sessionId}/messages?after={id}
     * Ambil pesan dalam sesi. Gunakan ?after=ID untuk polling incremental.
     */
    public function messages(Request $request, int $sessionId): JsonResponse
    {
        $session = ChatSession::find($sessionId);

        if (!$session || $session->patient_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $query = $session->chatMessages()
            ->with('sender:id,name,role')
            ->orderBy('created_at', 'asc');

        if ($request->has('after')) {
            $query->where('id', '>', (int) $request->after);
        }

        $messages = $query->get()->map(fn ($m) => [
            'id'         => $m->id,
            'sender_id'  => $m->sender_id,
            'sender_name'=> $m->sender->name ?? '',
            'sender_role'=> $m->sender->role ?? '',
            'content'    => $m->content,
            'created_at' => $m->created_at->toISOString(),
        ]);

        return response()->json(['data' => $messages], 200);
    }

    /**
     * POST /api/chat/{sessionId}/messages
     * Pasien kirim pesan.
     */
    public function sendMessage(Request $request, int $sessionId): JsonResponse
    {
        $session = ChatSession::find($sessionId);

        if (!$session || $session->patient_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $message = ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_id'       => $request->user()->id,
            'content'         => $validated['content'],
        ]);

        $message->load('sender:id,name,role');

        return response()->json([
            'id'          => $message->id,
            'sender_id'   => $message->sender_id,
            'sender_name' => $message->sender->name,
            'sender_role' => $message->sender->role,
            'content'     => $message->content,
            'created_at'  => $message->created_at->toISOString(),
        ], 201);
    }
}
