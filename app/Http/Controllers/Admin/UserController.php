<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
{
    $query = User::with('providerProfile')->latest();

    if (request('q')) {
        $query->where(function ($q) {
            $q->where('name', 'LIKE', '%' . request('q') . '%')
              ->orWhere('email', 'LIKE', '%' . request('q') . '%');
        });
    }

    if (request('role')) {
        $query->where('role', request('role'));
    }

    $users = $query->paginate(20)->withQueryString();

    $stats = [
        'total'    => User::count(),
        'clients'  => User::where('role', 'client')->count(),
        'providers'=> User::where('role', 'provider')->count(),
        'banned'   => User::where('is_banned', true)->count(),
    ];

    return view('admin.users.index', compact('users', 'stats'));
}

    public function show(User $user)
    {
        $user->load(['providerProfile', 'clientProfile',
                     'clientReservations', 'providerReservations']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'role'      => ['required', 'in:client,provider,admin'],
            'is_active' => ['boolean'],
            'is_banned' => ['boolean'],
        ]);

        $user->update([
            'name'      => $request->name,
            'role'      => $request->role,
            'is_active' => $request->boolean('is_active', true),
            'is_banned' => $request->boolean('is_banned', false),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete admin accounts.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted.');
    }

    // Ban/Unban rapide
    public function ban(User $user)
    {
        $user->update(['is_banned' => true]);
        return back()->with('success', 'User banned.');
    }

    public function unban(User $user)
    {
        $user->update(['is_banned' => false]);
        return back()->with('success', 'User unbanned.');
    }
}