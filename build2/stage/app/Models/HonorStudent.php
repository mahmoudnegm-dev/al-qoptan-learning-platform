<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HonorStudent extends Model
{
    protected $fillable = ['name', 'score', 'rank', 'grade_label', 'photo', 'position'];

    public function initials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name)) ?: [];
        $out = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $out .= mb_substr($p, 0, 1);
        }

        return $out !== '' ? $out : mb_substr($this->name, 0, 1);
    }
}
