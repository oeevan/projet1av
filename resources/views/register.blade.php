@extends('layouts.app')

@section('title', 'WishFlix - Créer un compte')

@section('styles')
  @vite('resources/css/login.css')
@endsection

@section('content')
  <section class="wish-login" aria-labelledby="register-title">
    <div class="card wish-login__card">
      <div class="card-body">
        <h1 id="register-title" class="card-title">Créer un compte</h1>
        <p class="wish-login__intro">Commencez votre propre wishlist.</p>

        <form class="wish-login__form" method="POST" action="{{ route('register') }}">
          @csrf

          <label class="form-control" for="name">
            <span class="label-text">Nom</span>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="input input-bordered" autofocus />
            @error('name') <p class="label text-error">{{ $message }}</p> @enderror
          </label>

          <label class="form-control" for="email">
            <span class="label-text">Email</span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input input-bordered" />
            @error('email') <p class="label text-error">{{ $message }}</p> @enderror
          </label>

          <label class="form-control" for="password">
            <span class="label-text">Mot de passe (8 caractères minimum)</span>
            <input id="password" type="password" name="password" class="input input-bordered" />
            @error('password') <p class="label text-error">{{ $message }}</p> @enderror
          </label>

          <label class="form-control" for="password_confirmation">
            <span class="label-text">Confirmer le mot de passe</span>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input input-bordered" />
          </label>

          <button class="btn btn-primary" type="submit">Créer mon compte</button>
        </form>

        <a class="link link-primary" href="{{ route('login') }}">J'ai déjà un compte</a>
      </div>
    </div>
  </section>
@endsection
