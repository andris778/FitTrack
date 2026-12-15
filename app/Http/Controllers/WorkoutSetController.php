<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use App\Models\WorkoutSet;
use Illuminate\Http\Request;

class WorkoutSetController extends Controller
{
    public function store(Request $request, Workout $workout)
    {
        $data = $request->validate([
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'weight'      => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'reps'        => ['nullable', 'integer', 'min:1', 'max:999'],
        ], $this->lv());

        $next = (int) $workout->sets()
            ->where('exercise_id', $data['exercise_id'])
            ->max('set_number') + 1;

        $workout->sets()->create([
            'exercise_id' => $data['exercise_id'],
            'set_number'  => $next,
            'weight'      => $data['weight'] ?? null,
            'reps'        => $data['reps'] ?? null,
            'is_warmup'   => $request->boolean('is_warmup'),
        ]);

        // Atstājam izvēlēto vingrinājumu un vērtības, lai nākamo sēriju var ievadīt ar vienu klikšķi.
        return redirect()
            ->route('workouts.show', $workout)
            ->withInput($request->only('exercise_id', 'weight', 'reps'))
            ->with('ok', 'Sērija pievienota.');
    }

    public function destroy(WorkoutSet $set)
    {
        $workoutId = $set->workout_id;
        $set->delete();

        return redirect()->route('workouts.show', $workoutId)->with('ok', 'Sērija dzēsta.');
    }
}
