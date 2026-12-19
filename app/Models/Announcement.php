<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['grade_id', 'title', 'body', 'is_pinned', 'published_at'];

    protected $casts = ['is_pinned' => 'boolean', 'published_at' => 'datetime'];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function scopeLive($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
