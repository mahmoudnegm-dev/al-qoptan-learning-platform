<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $fillable = ['name', 'slug', 'position'];

    public function grades()
    {
        return $this->hasMany(Grade::class)->orderBy('position');
    }
}
