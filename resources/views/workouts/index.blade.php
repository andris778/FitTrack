@extends('layout')
@section('title', 'Treniņi')
@section('content')
<h1>Treniņi</h1>

<section class="panel">
  <h2>Sākt jaunu treniņu</h2>
  <form method="POST" action="{{ route('workouts.store') }}" class="row">
    @csrf
    <label>Datums
      <input type="date" name="workout_date" value="{{ old('workout_date', now()->toDateString()) }}" required>
      @error('workout_date')<span class="field-err">{{ $message }}</span>@enderror
    </label>
    <label class="grow">Piezīmes
      <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Piemēram, kājas, labi justies">
    </label>
    <button class="btn">Sākt treniņu</button>
  </form>
</section>

@if ($records->isNotEmpty())
<section class="panel">
  <h2>Labākie svari</h2>
  <div class="records">
    @foreach ($records as $r)
      <div>{{ $r->exercise->name }}<strong>{{ rtrim(rtrim($r->max_weight, '0'), '.') }} kg</strong></div>
    @endforeach
  </div>
</section>
@endif

<section class="panel">
  <h2>Pēdējie treniņi</h2>
  @if ($workouts->isEmpty())
    <p class="muted">Vēl nav neviena treniņa. Izvēlies datumu augstāk un nospied „Sākt treniņu”.</p>
  @else
  <div class="scroll">
  <table>
    <thead><tr><th>Datums</th><th class="num">Sērijas</th><th>Piezīmes</th></tr></thead>
    <tbody>
    @foreach ($workouts as $w)
      <tr>
        <td><a href="{{ route('workouts.show', $w) }}">{{ $w->workout_date->format('d.m.Y') }}</a></td>
        <td class="num">{{ $w->sets_count }}</td>
        <td class="muted">{{ \Illuminate\Support\Str::limit($w->notes, 60) }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
  </div>
  @endif
</section>
@endsection
