@extends('layout')
@section('title', 'Treniņš ' . $workout->workout_date->format('d.m.Y'))
@section('content')
<p><a href="{{ route('workouts.index') }}">← Visi treniņi</a></p>
<h1>Treniņš {{ $workout->workout_date->format('d.m.Y') }}</h1>

<section class="panel set-form">
  <h2>Pievienot sēriju</h2>
  @if ($exercises->isEmpty())
    <p>Vispirms pievieno vingrinājumu sadaļā <a href="{{ route('exercises.index') }}">Vingrinājumi</a>.</p>
  @else
  <form method="POST" action="{{ route('sets.store', $workout) }}" class="row" id="set-form">
    @csrf
    <label class="grow">Vingrinājums
      <select name="exercise_id" id="exercise_id" required>
        @foreach ($exercises as $e)
          <option value="{{ $e->id }}" @selected(old('exercise_id', $workout->sets->last()?->exercise_id) == $e->id)>
            {{ $e->name }}{{ $e->muscle_group ? ' (' . $e->muscle_group . ')' : '' }}
          </option>
        @endforeach
      </select>
      @error('exercise_id')<span class="field-err">{{ $message }}</span>@enderror
    </label>
    <label>Svars, kg
      <input type="number" name="weight" id="weight" step="0.01" min="0" max="999.99" inputmode="decimal" value="{{ old('weight') }}" style="width:110px">
      @error('weight')<span class="field-err">{{ $message }}</span>@enderror
    </label>
    <label>Atkārtojumi
      <input type="number" name="reps" id="reps" step="1" min="1" max="999" inputmode="numeric" value="{{ old('reps') }}" style="width:110px">
      @error('reps')<span class="field-err">{{ $message }}</span>@enderror
    </label>
    <label class="check"><input type="checkbox" name="is_warmup" value="1"> Iesildīšanās</label>
    <button class="btn">Pievienot sēriju</button>
  </form>
  @endif
</section>

@forelse ($grouped as $exerciseId => $sets)
<section class="panel">
  <h2>{{ $sets->first()->exercise->name }}</h2>
  <div class="scroll">
  <table>
    <thead><tr><th>Sērija</th><th class="num">Svars</th><th class="num">Atkārtojumi</th><th></th></tr></thead>
    <tbody>
    @foreach ($sets as $s)
      <tr>
        <td>{{ $s->set_number }}.@if ($s->is_warmup)<span class="tag">iesildīšanās</span>@endif</td>
        <td class="num">{{ $s->weight !== null ? rtrim(rtrim($s->weight, '0'), '.') . ' kg' : '–' }}</td>
        <td class="num">{{ $s->reps ?? '–' }}</td>
        <td class="num">
          <form method="POST" action="{{ route('sets.destroy', $s) }}" onsubmit="return confirm('Dzēst šo sēriju?')">
            @csrf @method('DELETE')
            <button class="link-danger">Dzēst</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  </div>
</section>
@empty
<p class="muted">Šajā treniņā vēl nav sēriju.</p>
@endforelse

<section class="panel">
  <h2>Treniņa dati</h2>
  <form method="POST" action="{{ route('workouts.update', $workout) }}" class="row">
    @csrf @method('PUT')
    <label>Datums
      <input type="date" name="workout_date" value="{{ old('workout_date', $workout->workout_date->toDateString()) }}" required>
    </label>
    <label class="grow">Piezīmes
      <input type="text" name="notes" value="{{ old('notes', $workout->notes) }}">
    </label>
    <button class="btn ghost">Saglabāt</button>
  </form>
  <form method="POST" action="{{ route('workouts.destroy', $workout) }}" style="margin-top:14px"
        onsubmit="return confirm('Dzēst visu treniņu kopā ar sērijām?')">
    @csrf @method('DELETE')
    <button class="link-danger">Dzēst treniņu</button>
  </form>
</section>

<script>
  // Izvēloties vingrinājumu, ievadlaukos ieliekam pēdējo zināmo svaru un atkārtojumus.
  const last = @json($last);
  const sel = document.getElementById('exercise_id');
  const w = document.getElementById('weight');
  const r = document.getElementById('reps');
  function fill(force) {
    if (!sel) return;
    const l = last[sel.value];
    if (l && (force || (w.value === '' && r.value === ''))) {
      w.value = l.weight ?? '';
      r.value = l.reps ?? '';
    }
  }
  if (sel) {
    sel.addEventListener('change', () => { fill(true); r.focus(); });
    fill(false);
  }
</script>
@endsection
