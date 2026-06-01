<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\UpdateProfileRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; 

class ProfileController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user    = Auth::user();
        $profile = $user->clientProfile;

        return view('client.profile.edit', compact('user', 'profile'));
    }

    public function update(UpdateProfileRequest $request)
    {
        /** @var \App\Models\User $user */
        $user    = Auth::user();

        // ── Avatar upload ─────────────────────────────────
        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $path]);
        }

        // ── Update user base info ─────────────────────────
        $user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        // ── Update or create client profile ───────────────
        $user->clientProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'city'          => $request->city,
                'address'       => $request->address,
                'bio'           => $request->bio,
                'date_of_birth' => $request->date_of_birth,
            ]
        );

        return redirect()->route('client.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}