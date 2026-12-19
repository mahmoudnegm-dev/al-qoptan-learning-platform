<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'grade_label', 'body', 'is_approved'];

    protected $casts = ['is_approved' => 'boolean'];
}
