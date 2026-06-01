<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'provider_profile_id', 'category_id', 'title', 'description',
        'price', 'pricing_type', 'duration_hours', 'max_guests',
        'cancellation_policy', 'gallery', 'video_url', 'tags', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gallery'    => 'array',
            'tags'       => 'array',
            'is_active'  => 'boolean',
            'price'      => 'decimal:2',
        ];
    }

    public function provider()     { return $this->belongsTo(ProviderProfile::class, 'provider_profile_id'); }
    public function category()     { return $this->belongsTo(Category::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function publications() { return $this->hasMany(Publication::class); }

    public function scopeActive($q) { return $q->where('is_active', true); }
}
