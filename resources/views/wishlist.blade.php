@extends('layouts.app')

@section('title', 'WishFlix - Ma wishlist')

@section('styles')
  @vite('resources/css/wishlist.css')
@endsection

@section('content')
  <section class="wish-wishlist">
    <header class="wish-wishlist__header">
      <h1>Ma wishlist</h1>
      <p>Les jeux que vous avez mis de cote pour plus tard.</p>
    </header>

    @if ($games->isEmpty())
      <div role="alert" class="alert alert-info">
        <span>Votre wishlist est vide.</span>
        <a href="{{ route('home') }}" class="btn btn-sm btn-primary">Parcourir le catalogue</a>
      </div>
    @else
      <div class="wish-wishlist__grid">
        @foreach ($games as $game)
          @include('partials.game-card', ['inWishlist' => true])
        @endforeach
      </div>
    @endif
  </section>
@endsection
