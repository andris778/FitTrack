@extends('layout')
@section('title', 'Rezerves kopija')
@section('content')
<h1>Rezerves kopija</h1>

<section class="panel">
  <h2>Lejupielādēt datus</h2>
  <p class="muted">Viens JSON fails ar visiem vingrinājumiem, treniņiem un sērijām.</p>
  <a class="btn" href="{{ route('backup.export') }}" style="display:inline-block;text-decoration:none">Lejupielādēt rezerves kopiju</a>
</section>

<section class="panel">
  <h2>Atjaunot no faila</h2>
  <p class="muted">Visi pašreizējie dati tiks aizvietoti ar faila saturu.</p>
  <form method="POST" action="{{ route('backup.import') }}" enctype="multipart/form-data" class="row">
    @csrf
    <label class="grow">Rezerves kopijas fails (.json)
      <input type="file" name="file" accept=".json,application/json" required>
      @error('file')<span class="field-err">{{ $message }}</span>@enderror
    </label>
    <label class="check"><input type="checkbox" name="confirm" value="1"> Saprotu, ka esošie dati tiks aizvietoti</label>
    @error('confirm')<span class="field-err">{{ $message }}</span>@enderror
    <button class="btn ghost">Atjaunot datus</button>
  </form>
</section>
@endsection
