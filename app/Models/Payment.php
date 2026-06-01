<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'reservation_id', 'user_id', 'amount', 'currency',
        'status', 'method', 'transaction_id',
        'stripe_payment_intent_id', 'stripe_metadata',
        'invoice_path', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'stripe_metadata' => 'array',
            'paid_at'         => 'datetime',
            'amount'          => 'decimal:2',
        ];
    }

    public function reservation() { return $this->belongsTo(Reservation::class); }
    public function user()        { return $this->belongsTo(User::class); }

    public function isPaid(): bool { return $this->status === 'paid'; }
}
