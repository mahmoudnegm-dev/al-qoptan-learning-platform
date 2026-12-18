<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['stage_id', 'name', 'slug', 'badge', 'tagline', 'intro', 'image', 'position'];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class)->orderBy('position');
    }

    public function lessons()
    {
        return Lesson::whereIn('unit_id', $this->units()->select('id'))->orderBy('position');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
