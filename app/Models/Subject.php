<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Subject extends Model
{
    protected $fillable = ['grade_id', 'name', 'slug', 'description', 'icon', 'color', 'position'];

    protected static function booted(): void
    {
        static::saving(function (self $subject) {
            if (blank($subject->slug)) {
                $base = Str::slug($subject->name) ?: 'subject';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $subject->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $subject->slug = $slug;
            }
        });
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class)->orderBy('position');
    }

    public function lessons()
    {
        return Lesson::whereIn('unit_id', $this->units()->select('id'))->orderBy('position');
    }

    public function lessonsCount(): int
    {
        return $this->lessons()->count();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function averageRating(): ?float
    {
        $avg = $this->reviews()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
