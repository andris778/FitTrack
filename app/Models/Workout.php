<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['workout_date', 'notes'];
    protected $casts = ['workout_date' => 'date'];

    public function sets()
    {
        return $this->hasMany(WorkoutSet::class);
    }
}
