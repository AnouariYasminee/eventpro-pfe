<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $conversations = Conversation::with(['client', 'provider', 'lastMessage'])
            ->where(function ($q) use ($user) {
                $q->where('client_id', $user->id)
                  ->orWhere('provider_id', $user->id);
            })
            ->orderBy('last_message_at', 'desc')
            ->paginate(20);

        return view('chat.index', compact('conversations'));
    }

    public function show(User $user)
{
    $authUser = Auth::user();

    if ($authUser->role === 'client' && $user->role === 'provider') {
        $clientId = $authUser->id;
        $providerId = $user->id;
    } elseif ($authUser->role === 'provider' && $user->role === 'client') {
        $clientId = $user->id;
        $providerId = $authUser->id;
    } else {
        abort(403, 'Chat only between client and provider.');
    }

    $conversation = Conversation::firstOrCreate(
        ['client_id' => $clientId, 'provider_id' => $providerId],
        ['last_message_at' => now()]
    );

    $messages = $conversation->messages()
        ->with('sender')
        ->orderBy('created_at', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    $conversation->messages()
        ->where('sender_id', '!=', $authUser->id)
        ->whereNull('read_at')
        ->update(['read_at' => now()]);

    return view('chat.show', compact('conversation', 'messages', 'user'));
}

    public function sendMessage(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $request->body,
        ]);

        $message->load('sender');

        $conversation->update([
            'last_message_at' => now(),
        ]);

        broadcast(new MessageSent($message))->toOthers();

        $otherUser = $conversation->client_id === $user->id
            ? $conversation->provider
            : $conversation->client;

        return redirect()
            ->route('chat.show', $otherUser->id)
            ->with('success', 'Message envoyé.');
    }

    private function authorizeConversation(Conversation $conversation): void
    {
        $user = Auth::user();

        if (
            $conversation->client_id !== $user->id &&
            $conversation->provider_id !== $user->id
        ) {
            abort(403);
        }
    }
}