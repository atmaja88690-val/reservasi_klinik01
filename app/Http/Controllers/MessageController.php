<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\JsonResponse;

class MessageController extends Controller
{
    /**
     * GET /api/messages
     * Return all messages.
     */
    public function index(): JsonResponse
    {
        return response()->json(Message::all(), 200);
    }
}
