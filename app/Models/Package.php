<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'title', 'description', 'price', 'currency', 'duration_label', 'access_days',
        'badge', 'features', 'cta_url', 'is_popular', 'is_active', 'grade_slugs', 'position',
    ];

    protected $casts = ['is_popular' => 'boolean', 'is_active' => 'boolean', 'grade_slugs' => 'array'];

    public function featureList(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->features))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /** Grades this package unlocks (slugs). Empty means "all grades". */
    public function gradeSlugs(): array
    {
        return array_values(array_filter((array) ($this->grade_slugs ?? [])));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
