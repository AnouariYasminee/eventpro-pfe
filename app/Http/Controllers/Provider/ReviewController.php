<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function reply(Request $request, Review $review)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($review->provider_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'reply' => ['required', 'string', 'max:500'],
        ]);

        $review->update([
            'provider_reply' => $request->reply,
            'replied_at'     => now(),
        ]);

        return back()->with('success', '✅ Reply posted!');
    }
    public function index()
{
    return view('provider.reviews.index');
}
}