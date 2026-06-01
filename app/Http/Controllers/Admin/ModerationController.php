<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function index()
    {
        $pending = Publication::with(['provider.user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10, ['*'], 'pending');

        $flagged = Publication::with(['provider.user', 'category'])
            ->where('status', 'flagged')
            ->latest()
            ->paginate(10, ['*'], 'flagged');

        $total = Publication::whereIn('status', ['pending', 'flagged'])->count();

        return view('admin.moderation.index', compact('pending', 'flagged', 'total'));
    }

    public function approve(Request $request, Publication $publication)
    {
        $publication->update([
            'status' => 'approved',
            'ai_moderation_notes' => 'Manually approved by admin.',
        ]);

        NotificationHelper::send(
            $publication->provider->user_id,
            'publication_approved',
            '✅ Your publication has been approved!'
        );

        return redirect()
            ->back()
            ->with('success', '✅ Publication approved!');
    }

    public function reject(Request $request, Publication $publication)
    {
        $reason = $request->reason ?? 'Policy violation.';

        $publication->update([
            'status' => 'rejected',
            'ai_moderation_notes' => $reason,
        ]);

        NotificationHelper::send(
            $publication->provider->user_id,
            'publication_rejected',
            '❌ Your publication was rejected: ' . $reason
        );

        return redirect()
            ->back()
            ->with('success', '❌ Publication rejected.');
    }
}
