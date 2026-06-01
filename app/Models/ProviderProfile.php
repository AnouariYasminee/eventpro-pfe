<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProviderProfile extends Model
{
    protected $fillable = [
        'user_id', 'business_name', 'bio', 'city', 'address',
        'status', 'rating_avg', 'review_count',
        'min_price', 'max_price', 'website',
        'social_links', 'is_featured', 'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'is_featured'  => 'boolean',
            'rating_avg'   => 'decimal:2',
        ];
    }

    // ── Relationships ─────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function verificationDocs(): HasMany
    {
        return $this->hasMany(VerificationDocument::class);
    }

    public function followers(): HasMany
    {
        return $this->hasMany(Follow::class);
    }

    // ── Helpers ───────────────────────────────────────────

    public function isVerified(): bool { return $this->status === 'verified'; }
    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
}