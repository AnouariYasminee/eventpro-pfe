<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    $conversation = \App\Models\Conversation::find($conversationId);

    if (! $conversation) return false;

    return $user->id === $conversation->client_id ||
           $user->id === $conversation->provider_id;
});