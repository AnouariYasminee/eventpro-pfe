<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $fillable = [
        'ref_code', 'client_id', 'provider_id', 'service_id',
        'event_date', 'event_address', 'guest_count',
        'total_price', 'status', 'payment_method',
        'notes', 'cancellation_reason',
        'confirmed_at', 'completed_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date'    => 'datetime',
            'confirmed_at'  => 'datetime',
            'completed_at'  => 'datetime',
            'cancelled_at'  => 'datetime',
            'total_price'   => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Reservation $r) {
            $r->ref_code = 'EVT-' . strtoupper(Str::random(8));
        });
    }

    public function client()  { return $this->belongsTo(User::class, 'client_id'); }
    public function provider() { return $this->belongsTo(User::class, 'provider_id'); }
    public function service()  { return $this->belongsTo(Service::class); }
    public function payment()  { return $this->hasOne(Payment::class); }
    public function review()   { return $this->hasOne(Review::class); }

    public function scopePending($q)   { return $q->where('status', 'pending'); }
    public function scopeCompleted($q) { return $q->where('status', 'completed'); }

    public function isReviewable(): bool
    {
        return $this->status === 'completed' && ! $this->review()->exists();
    }
}
