<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    protected $fillable = [
        'provider_profile_id', 'category_id', 'service_id',
        'caption', 'media', 'media_type', 'status',
        'ai_moderated', 'ai_moderation_notes',
        'likes_count', 'comments_count', 'views_count',
    ];

    protected function casts(): array
    {
        return ['media' => 'array', 'ai_moderated' => 'boolean'];
    }

    public function provider()  { return $this->belongsTo(ProviderProfile::class, 'provider_profile_id'); }
    public function category()  { return $this->belongsTo(Category::class); }
    public function service()   { return $this->belongsTo(Service::class); }
    public function comments()  { return $this->hasMany(Comment::class); }
    public function likes()     { return $this->morphMany(Like::class, 'likeable'); }
    public function reports()   { return $this->morphMany(Report::class, 'reportable'); }

    public function scopeApproved($q) { return $q->where('status', 'approved'); }
    public function scopePending($q)  { return $q->where('status', 'pending'); }
}
