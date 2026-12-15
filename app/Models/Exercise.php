<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['name', 'muscle_group'];

    public function sets()
    {
        return $this->hasMany(WorkoutSet::class);
    }
}
