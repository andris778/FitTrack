<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkoutController extends Controller
{
    public function index()
    {
        $workouts = Workout::withCount('sets')
            ->orderByDesc('workout_date')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        // Labākais svars katrā vingrinājumā (bez iesildīšanās sērijām).
        $records = WorkoutSet::select('exercise_id', DB::raw('MAX(weight) as max_weight'))
            ->where('is_warmup', false)
            ->whereNotNull('weight')
            ->groupBy('exercise_id')
            ->orderByDesc('max_weight')
            ->with('exercise')
            ->limit(6)
            ->get();

        return view('workouts.index', compact('workouts', 'records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'workout_date' => ['nullable', 'date'],
            'notes'        => ['nullable', 'string', 'max:5000'],
        ], $this->lv());

        $workout = Workout::create([
            'workout_date' => $data['workout_date'] ?? now()->toDateString(),
            'notes'        => $data['notes'] ?? null,
        ]);

        return redirect()->route('workouts.show', $workout);
    }

    public function show(Workout $workout)
    {
        $workout->load(['sets' => fn ($q) => $q->orderBy('exercise_id')->orderBy('set_number'), 'sets.exercise']);

        $exercises = Exercise::orderBy('muscle_group')->orderBy('name')->get();

        // Pēdējais svars un atkārtojumi katram vingrinājumam (ātrai ievadei).
        $last = collect(DB::select(
            'SELECT DISTINCT ON (exercise_id) exercise_id, weight, reps
             FROM workout_sets ORDER BY exercise_id, id DESC'
        ))->keyBy('exercise_id');

        $grouped = $workout->sets->groupBy('exercise_id');

        return view('workouts.show', compact('workout', 'exercises', 'last', 'grouped'));
    }

    public function update(Request $request, Workout $workout)
    {
        $data = $request->validate([
            'workout_date' => ['required', 'date'],
            'notes'        => ['nullable', 'string', 'max:5000'],
        ], $this->lv());

        $workout->update($data);

        return back()->with('ok', 'Treniņš saglabāts.');
    }

    public function destroy(Workout $workout)
    {
        $workout->delete();

        return redirect()->route('workouts.index')->with('ok', 'Treniņš dzēsts.');
    }
}
