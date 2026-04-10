<?php

namespace App\Http\Controllers;

use App\Models\ChatResponse;
use Illuminate\Http\JsonResponse;

class ChatResponseController extends Controller
{
    /**
     * GET /api/chat-responses
     * Return welcome message and all chat response strings.
     */
    public function index(): JsonResponse
    {
        $welcome   = ChatResponse::where('type', 'welcome')->first()?->content ?? '';
        $responses = ChatResponse::where('type', 'response')->pluck('content');

        return response()->json([
            'welcome'   => $welcome,
            'responses' => $responses,
        ], 200);
    }
}
