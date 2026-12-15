@extends('layout')
@section('title', 'Vingrinājumi')
@section('content')
<h1>Vingrinājumi</h1>

<section class="panel">
  <h2>Jauns vingrinājums</h2>
  <form method="POST" action="{{ route('exercises.store') }}" class="row">
    @csrf
    <label class="grow">Nosaukums
      <input type="text" name="name" value="{{ old('name') }}" maxlength="100" required>
      @error('name')<span class="field-err">{{ $message }}</span>@enderror
    </label>
    <label>Muskuļu grupa
      <input type="text" name="muscle_group" value="{{ old('muscle_group') }}" maxlength="50" placeholder="Piemēram, Kājas">
    </label>
    <button class="btn">Pievienot</button>
  </form>
</section>

<section class="panel">
  <div class="scroll">
  <table>
    <thead><tr><th>Nosaukums</th><th>Muskuļu grupa</th><th class="num">Sērijas</th><th></th></tr></thead>
    <tbody>
    @foreach ($exercises as $e)
      <tr>
        <td>{{ $e->name }}</td>
        <td class="muted">{{ $e->muscle_group }}</td>
        <td class="num">{{ $e->sets_count }}</td>
        <td class="num">
          <form method="POST" action="{{ route('exercises.destroy', $e) }}" onsubmit="return confirm('Dzēst vingrinājumu?')">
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
@endsection
