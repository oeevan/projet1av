@extends('layouts.app')

@section('title', 'Modifier le jeu')

@section('content')
<section class="max-w-2xl mx-auto py-6">
  <div class="card bg-base-200 shadow-xl">
    <div class="card-body">
      <h1 class="card-title text-2xl">Modifier le jeu</h1>

      <form method="POST" action="{{ route('games.update', $game) }}" enctype="multipart/form-data" class="grid gap-3">
        @csrf
        @method('PUT')

        @include('games.fields')

        <div class="card-actions justify-end mt-2">
          <a href="{{ route('games.show', $game) }}" class="btn btn-ghost">Annuler</a>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
