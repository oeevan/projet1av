@extends('layouts.app')

@section('title', 'Plateformes')

@section('content')
<section class="max-w-3xl mx-auto py-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Plateformes</h1>
    <a href="{{ route('platforms.create') }}" class="btn btn-primary btn-sm">Nouvelle plateforme</a>
  </div>

  <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100">
    <table class="table table-zebra">
      <thead>
        <tr>
          <th>Nom</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($platforms as $platform)
          <tr>
            <td>
              {{ $platform->name }}
              <span class="badge badge-ghost badge-sm">{{ $platform->games_count }} jeu(x)</span>
            </td>
            <td>
              <div class="flex justify-end gap-2">
                <a href="{{ route('platforms.edit', $platform) }}" class="btn btn-xs btn-outline">Modifier</a>
                <form method="POST" action="{{ route('platforms.destroy', $platform) }}" onsubmit="return confirm('Supprimer « {{ $platform->name }} » ?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-xs btn-error">Supprimer</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="2" class="text-center opacity-60">Aucune plateforme</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
