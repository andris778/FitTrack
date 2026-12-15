<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            ['name' => 'Pietupieni',     'muscle_group' => 'Kājas'],
            ['name' => 'Spiešana guļus', 'muscle_group' => 'Krūtis'],
            ['name' => 'Pievilkšanās',   'muscle_group' => 'Mugura'],
            ['name' => 'Svaru celšana',  'muscle_group' => 'Mugura'],
        ];

        foreach ($exercises as $e) {
            Exercise::firstOrCreate(['name' => $e['name']], $e);
        }
    }
}
