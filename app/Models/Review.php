<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'reservation_id', 'client_id', 'provider_id',
        'rating', 'comment', 'provider_reply',
        'replied_at', 'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
            'is_visible' => 'boolean',
        ];
    }

    public function reservation() { return $this->belongsTo(Reservation::class); }
    public function client()      { return $this->belongsTo(User::class, 'client_id'); }
    public function provider()    { return $this->belongsTo(User::class, 'provider_id'); }

    public function scopeVisible($q) { return $q->where('is_visible', true); }
}
