<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\UpdateProfileRequest;
use App\Models\VerificationDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user    = Auth::user();
        $profile = $user->providerProfile;
        $docs    = $profile
                    ? $profile->verificationDocs()->latest()->get()
                    : collect();

        return view('provider.profile.edit', compact('user', 'profile', 'docs'));
    }

    public function update(UpdateProfileRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // ── Avatar upload ─────────────────────────────────
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $path]);
        }

        // ── Update user ───────────────────────────────────
        $user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        // ── Update or create provider profile ─────────────
        $profile = $user->providerProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'business_name' => $request->business_name,
                'bio'           => $request->bio,
                'city'          => $request->city,
                'address'       => $request->address,
                'website'       => $request->website,
                'social_links'  => $request->social_links ?? [],
                'status'        => $user->providerProfile?->status ?? 'pending',
            ]
        );

        // ── Verification documents upload ─────────────────
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('verification-docs', 'public');
                VerificationDocument::create([
                    'provider_profile_id' => $profile->id,
                    'type'                => 'id_card',
                    'file_path'           => $path,
                    'status'              => 'pending',
                ]);
            }
        }

        return redirect()->route('provider.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}