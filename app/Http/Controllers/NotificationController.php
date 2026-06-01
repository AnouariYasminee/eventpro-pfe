<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(20);

        // Marquer toutes comme lues
        $user->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($request->id) {
            $user->notifications()
                ->where('id', $request->id)
                ->update(['read_at' => now()]);
        } else {
            $user->notifications()
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

       return redirect()
    ->back()
    ->with('success', 'Notifications marked as read.');
    }

    public function unreadCount()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return response()->json([
            'count' => $user->notifications()->whereNull('read_at')->count(),
        ]);
    }
    public function recent()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $notifications = $user->notifications()
        ->latest()
        ->take(10)
        ->get()
        ->map(function ($n) {
            return [
                'id'         => $n->id,
                'type'       => $n->type,
                'data'       => is_string($n->data) ? json_decode($n->data, true) : $n->data,
                'read_at'    => $n->read_at,
                'created_at' => $n->created_at,
            ];
        });

    return response()->json(['notifications' => $notifications]);
}
}