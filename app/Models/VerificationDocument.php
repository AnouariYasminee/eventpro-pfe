<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationDocument extends Model
{
    protected $fillable = [
        'provider_profile_id', 'type',
        'file_path', 'status', 'admin_notes',
    ];

    public function providerProfile() { return $this->belongsTo(ProviderProfile::class); }
}
