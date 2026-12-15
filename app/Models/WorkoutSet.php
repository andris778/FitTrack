<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutSet extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['workout_id', 'exercise_id', 'set_number', 'weight', 'reps', 'is_warmup'];
    protected $casts = ['is_warmup' => 'boolean'];

    public function workout()
    {
        return $this->belongsTo(Workout::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
