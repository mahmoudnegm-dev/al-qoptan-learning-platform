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

    public function subjects()
    {
        return $this->hasMany(Subject::class)->orderBy('position');
    }

    public function lessons()
    {
        return Lesson::whereIn('unit_id', $this->units()->select('id'))->orderBy('position');
    }

    public function studentsCount(): int
    {
        return User::where('role', 'student')->where('grade_slug', $this->slug)->count();
    }

    /** Cover image: the teacher's own image when set, otherwise the grade's
     *  own social-studies artwork (nine real covers, one per grade). */
    public function coverUrl(): string
    {
        $default = 'img/lessons/01-location.jpg';

        if ($this->image && $this->image !== $default && is_file(public_path($this->image))) {
            return asset($this->image);
        }

        $covers = [
            'img/lessons/01-location.jpg',
            'img/lessons/02-sources.jpg',
            'img/lessons/03-egypt-world.jpg',
            'img/lessons/04-governorates.jpg',
            'img/lessons/05-flag.jpg',
            'img/lessons/06-national-days.jpg',
            'img/lessons/07-our-land.jpg',
            'img/lessons/08-climate.jpg',
            'img/lessons/09-environments.jpg',
        ];

        return asset($covers[max(0, ($this->position - 1)) % count($covers)]);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
