<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'reporter_id', 'reportable_id', 'reportable_type',
        'reason', 'details', 'status',
        'admin_notes', 'resolved_by', 'resolved_at',
    ];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function reporter()   { return $this->belongsTo(User::class, 'reporter_id'); }
    public function reportable() { return $this->morphTo(); }
    public function resolver()   { return $this->belongsTo(User::class, 'resolved_by'); }
}
