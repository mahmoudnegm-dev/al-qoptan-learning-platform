<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['unit_id', 'title', 'description', 'image', 'video_url', 'bank_url', 'answer_url', 'is_free', 'position'];

    protected $casts = ['is_free' => 'boolean'];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function grade()
    {
        return $this->unit?->grade;
    }
}
