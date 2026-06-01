<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'role', 'phone', 'avatar',
        'is_active', 'is_banned', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'is_banned'         => 'boolean',
            'last_login_at'     => 'datetime',
        ];
    }

    // ── Role helpers ──────────────────────────────────────
    public function isClient(): bool   { return $this->role === 'client'; }
    public function isProvider(): bool { return $this->role === 'provider'; }
    public function isAdmin(): bool    { return $this->role === 'admin'; }

    // ── Profiles ──────────────────────────────────────────
    public function clientProfile()   { return $this->hasOne(ClientProfile::class); }
    public function providerProfile() { return $this->hasOne(ProviderProfile::class); }

    // ── Reservations ──────────────────────────────────────
    public function clientReservations()   { return $this->hasMany(Reservation::class, 'client_id'); }
    public function providerReservations() { return $this->hasMany(Reservation::class, 'provider_id'); }

    // ── Reviews ───────────────────────────────────────────
    public function clientReviews()   { return $this->hasMany(Review::class, 'client_id'); }
    public function providerReviews() { return $this->hasMany(Review::class, 'provider_id'); }

    // ── Conversations ─────────────────────────────────────
    public function clientConversations()   { return $this->hasMany(Conversation::class, 'client_id'); }
    public function providerConversations() { return $this->hasMany(Conversation::class, 'provider_id'); }

    // ── Autres ────────────────────────────────────────────
    public function sentMessages() { return $this->hasMany(Message::class, 'sender_id'); }
    public function following()    { return $this->hasMany(Follow::class, 'follower_id'); }
    public function reports()      { return $this->hasMany(Report::class, 'reporter_id'); }
    public function payments()     { return $this->hasMany(Payment::class); }
    public function notifications(){ return $this->morphMany(\Illuminate\Notifications\DatabaseNotification::class, 'notifiable') ->orderBy('created_at', 'desc');}
}