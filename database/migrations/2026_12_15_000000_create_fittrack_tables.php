<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vingrinājumi.
        Schema::create('exercises', function (Blueprint $table) {
            $table->increments('id');                       // SERIAL
            $table->string('name', 100)->unique();          // Piemēram, "Pietupieni".
            $table->string('muscle_group', 50)->nullable(); // Piemēram, "Kājas".
            $table->timestamp('created_at')->useCurrent();
        });

        // Treniņu sesijas.
        Schema::create('workouts', function (Blueprint $table) {
            $table->increments('id');
            $table->date('workout_date')->default(DB::raw('CURRENT_DATE'));
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // Sērijas.
        Schema::create('workout_sets', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('workout_id');
            $table->unsignedInteger('exercise_id');
            $table->integer('set_number');
            $table->decimal('weight', 5, 2)->nullable();
            $table->integer('reps')->nullable();
            $table->boolean('is_warmup')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('workout_id')->references('id')->on('workouts')->cascadeOnDelete();
            $table->foreign('exercise_id')->references('id')->on('exercises')->restrictOnDelete();

            $table->index('workout_id', 'idx_workout_sets_workout_id');
            $table->index('exercise_id', 'idx_workout_sets_exercise_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_sets');
        Schema::dropIfExists('workouts');
        Schema::dropIfExists('exercises');
    }
};
