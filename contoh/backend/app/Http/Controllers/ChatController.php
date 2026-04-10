<?php

namespace App\Http\Controllers;

use App\Events\NewMessage;
use App\Models\ChatSession;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * POST /api/chats
     * Patient initiates a chat session — reuse existing open session if any.
     * Requirements: 6.1
     */
    public function initiate(Request $request): JsonResponse
    {
        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            return response()->json([
                'success' => false,
                'message' => 'No admin available to handle chat.',
            ], 422);
        }

        // Reuse existing session between this patient and admin
        $session = ChatSession::firstOrCreate(
            [
                'patient_id' => $request->user()->id,
                'admin_id'   => $admin->id,
            ]
        );

        return response()->json([
            'success' => true,
            'data'    => $session,
        ], 201);
    }

    /**
     * GET /api/chats/{sessionId}/messages
     * Patient retrieves messages for their chat session (flat list, ordered asc).
     * Requirements: 6.5, 6.6
     */
    public function messages(Request $request, int $sessionId): JsonResponse
    {
        $session = ChatSession::find($sessionId);

        if (! $session || $session->patient_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden.',
            ], 403);
        }

        $messages = $session->messages()
            ->with('sender:id,name,role')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $messages,
        ]);
    }

    /**
     * POST /api/chats/{sessionId}/messages
     * Patient sends a message in their chat session.
     * Requirements: 6.3, 6.4
     */
    public function sendMessage(Request $request, int $sessionId): JsonResponse
    {
        $session = ChatSession::find($sessionId);

        if (! $session || $session->patient_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden.',
            ], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'chat_session_id' => $session->id,
            'sender_id'       => $request->user()->id,
            'recipient_id'    => $session->admin_id,
            'content'         => $validated['content'],
        ]);

        $message->load('sender:id,name,role');

        // Broadcast only if queue/reverb is running, otherwise skip gracefully
        try {
            broadcast(new NewMessage($message));
        } catch (\Throwable) {
            // Broadcasting unavailable — message still saved
        }

        return response()->json([
            'success' => true,
            'data'    => $message,
        ], 201);
    }

    /**
     * GET /api/admin/chats
     * Admin lists all chat sessions with patient and latest message.
     * Requirements: 6.8
     */
    public function adminIndex(): JsonResponse
    {
        $sessions = ChatSession::with(['patient', 'messages' => function ($query) {
            $query->latest()->limit(1);
        }])->paginate(15);

        return response()->json([
            'success' => true,
            'data'    => $sessions,
        ]);
    }

    /**
     * POST /api/admin/chats/{sessionId}/messages
     * Admin sends a message to a patient in a chat session.
     * Requirements: 6.8
     */
    public function adminSendMessage(Request $request, int $sessionId): JsonResponse
    {
        $session = ChatSession::find($sessionId);

        if (! $session) {
            return response()->json([
                'success' => false,
                'message' => 'Chat session not found.',
            ], 404);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'chat_session_id' => $session->id,
            'sender_id'       => $request->user()->id,
            'recipient_id'    => $session->patient_id,
            'content'         => $validated['content'],
        ]);

        $message->load('sender:id,name,role');

        try {
            broadcast(new NewMessage($message));
        } catch (\Throwable) {
            // Broadcasting unavailable — message still saved
        }

        return response()->json([
            'success' => true,
            'data'    => $message,
        ], 201);
    }
}
