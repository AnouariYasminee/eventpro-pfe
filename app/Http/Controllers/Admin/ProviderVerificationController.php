<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\ProviderProfile;
use Illuminate\Http\Request;

class ProviderVerificationController extends Controller
{
    public function index()
    {
        $providers = ProviderProfile::with([
                'user',
                'verificationDocs'
            ])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.providers.pending', compact('providers'));
    }

    public function verify(Request $request, ProviderProfile $provider)
    {
        $provider->update([
            'status' => 'verified',
        ]);

        NotificationHelper::send(
            $provider->user_id,
            'account_verified',
            '✅ Your provider account has been verified!'
        );

        return redirect()
            ->back()
            ->with('success', 'Provider verified successfully!');
    }

    public function reject(Request $request, ProviderProfile $provider)
    {
        $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $provider->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason ?? 'Account rejected.',
        ]);

        NotificationHelper::send(
            $provider->user_id,
            'account_rejected',
            '❌ Your account was rejected: ' . ($request->reason ?? 'Contact support.')
        );

        return redirect()
            ->back()
            ->with('success', 'Provider rejected.');
    }
}