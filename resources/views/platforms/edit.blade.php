@extends('layouts.app')

@section('title', 'Modifier la plateforme')

@section('content')
<section class="max-w-md mx-auto py-6">
  <div class="card bg-base-200 shadow-xl">
    <div class="card-body">
      <h1 class="card-title text-2xl">Modifier la plateforme</h1>

      <form method="POST" action="{{ route('platforms.update', $platform) }}" class="grid gap-3">
        @csrf
        @method('PUT')

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Nom</legend>
          <input type="text" name="name" value="{{ old('name', $platform->name) }}" class="input w-full" maxlength="50" />
          @error('name') <p class="label text-error">{{ $message }}</p> @enderror
        </fieldset>

        <div class="card-actions justify-end mt-2">
          <a href="{{ route('platforms.index') }}" class="btn btn-ghost">Annuler</a>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
