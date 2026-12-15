<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index()
    {
        $exercises = Exercise::withCount('sets')->orderBy('muscle_group')->orderBy('name')->get();

        return view('exercises.index', compact('exercises'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:100', 'unique:exercises,name'],
            'muscle_group' => ['nullable', 'string', 'max:50'],
        ], $this->lv());

        Exercise::create($data);

        return back()->with('ok', 'Vingrinājums pievienots.');
    }

    public function destroy(Exercise $exercise)
    {
        if ($exercise->sets()->exists()) {
            return back()->withErrors(['delete' => 'Vingrinājumu nevar dzēst, jo tas ir izmantots treniņos.']);
        }

        $exercise->delete();

        return back()->with('ok', 'Vingrinājums dzēsts.');
    }
}
