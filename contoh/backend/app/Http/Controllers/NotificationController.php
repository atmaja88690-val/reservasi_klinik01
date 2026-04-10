<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * GET /api/notifications
     * List authenticated patient's notifications, newest first.
     * Requirements: 5.5
     */
    public function index(Request $request): JsonResponse
    {
        $notifications = Notification::where('recipient_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $notifications,
        ]);
    }

    /**
     * PATCH /api/notifications/{id}/read
     * Mark a notification as read.
     * Requirements: 5.5
     */
    public function markAsRead(Request $request, int $id): JsonResponse
    {
        $notification = Notification::where('recipient_id', Auth::id())->find($id);

        if (! $notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        $notification->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'data'    => $notification,
        ]);
    }
}
