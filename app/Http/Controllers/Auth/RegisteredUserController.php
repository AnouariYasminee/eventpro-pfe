<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ClientProfile;
use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', Rule::in(['client', 'provider'])],
            'phone'    => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,   // ← client ou provider
            'phone'    => $request->phone,
        ]);

        // Auto-create profile based on role
        if ($user->role === 'client') {
            ClientProfile::create(['user_id' => $user->id]);
        } elseif ($user->role === 'provider') {
            ProviderProfile::create([
                'user_id'       => $user->id,
                'business_name' => $user->name,
                'status'        => 'pending',
            ]);
        }

        event(new Registered($user));
        Auth::login($user);

        // Redirect based on role
        return redirect()->route(match($user->role) {
            'provider' => 'provider.dashboard',
            default    => 'client.dashboard',
        });
    }
}