<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug', 'description',
        'icon', 'image', 'sort_order', 'is_active',
    ];

    public function services()     { return $this->hasMany(Service::class); }
    public function publications() { return $this->hasMany(Publication::class); }

    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order'); }
}