<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    private const COLUMNS = [
        'exercises'    => ['id', 'name', 'muscle_group', 'created_at'],
        'workouts'     => ['id', 'workout_date', 'notes', 'created_at'],
        'workout_sets' => ['id', 'workout_id', 'exercise_id', 'set_number', 'weight', 'reps', 'is_warmup', 'created_at'],
    ];

    public function index()
    {
        return view('backup.index');
    }

    public function export()
    {
        $payload = ['exported_at' => now()->toIso8601String()];
        foreach (array_keys(self::COLUMNS) as $table) {
            $payload[$table] = DB::table($table)->orderBy('id')->get()->map(fn ($r) => (array) $r)->all();
        }

        $name = 'fittrack-backup-' . now()->format('Y-m-d_H-i') . '.json';

        return response()->streamDownload(
            fn () => print(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)),
            $name,
            ['Content-Type' => 'application/json']
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file'    => ['required', 'file', 'max:20480'],
            'confirm' => ['accepted'],
        ], $this->lv() + ['accepted' => 'Apstiprini, ka esošie dati tiks aizvietoti.']);

        $json = json_decode(file_get_contents($request->file('file')->getRealPath()), true);

        if (! is_array($json) || ! isset($json['exercises'], $json['workouts'], $json['workout_sets'])) {
            return back()->withErrors(['file' => 'Fails nav derīga FitTrack rezerves kopija.']);
        }

        DB::transaction(function () use ($json) {
            DB::table('workout_sets')->delete();
            DB::table('workouts')->delete();
            DB::table('exercises')->delete();

            foreach (self::COLUMNS as $table => $columns) {
                foreach (array_chunk($json[$table], 500) as $chunk) {
                    DB::table($table)->insert(array_map(fn ($row) => Arr::only($row, $columns), $chunk));
                }
                // Sinhronizējam SERIAL secību ar importētajiem ID.
                DB::statement(
                    "SELECT setval(pg_get_serial_sequence('{$table}', 'id'),
                            COALESCE((SELECT MAX(id) FROM {$table}), 1),
                            (SELECT MAX(id) FROM {$table}) IS NOT NULL)"
                );
            }
        });

        return redirect()->route('backup.index')->with('ok', 'Dati atjaunoti no rezerves kopijas.');
    }
}
