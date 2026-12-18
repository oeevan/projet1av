@extends('layouts.app')

@section('title', 'WishFlix - Accès refusé')

@section('styles')
  @vite('resources/css/404.css')
@endsection

@section('content')
        <section class="wish-not-found" aria-labelledby="not-found-title">
          <h1 id="not-found-title">403</h1>
          <p>Vous n'avez pas le droit d'ouvrir cette page.</p>
          <a class="btn btn-primary" href="{{ route('home') }}">Retourner au catalogue</a>
        </section>
@endsection
