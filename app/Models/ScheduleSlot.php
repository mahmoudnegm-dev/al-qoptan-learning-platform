<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleSlot extends Model
{
    protected $fillable = ['grade_label', 'title', 'day', 'time', 'place', 'note', 'position'];
}
