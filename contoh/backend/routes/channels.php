<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Private channel for patient notifications
Broadcast::channel('patient.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

// Private channel for chat sessions
Broadcast::channel('chat.{sessionId}', function ($user, $sessionId) {
    $session = \App\Models\ChatSession::find($sessionId);

    if (! $session) {
        return false;
    }

    return $user->id === $session->patient_id || $user->isAdmin();
});
