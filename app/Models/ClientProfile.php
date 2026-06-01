<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientProfile extends Model
{
    protected $fillable = [
        'user_id', 'city', 'address', 'bio',
        'date_of_birth', 'event_preferences',
    ];

    protected function casts(): array
    {
        return [
            'event_preferences' => 'array',
            'date_of_birth'     => 'date',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
}