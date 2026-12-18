@extends('layouts.app')

@section('title', 'WishFlix - Connexion')

@section('styles')
  @vite('resources/css/login.css')
@endsection

@section('content')
        <section class="wish-login" aria-labelledby="login-title">
          <div class="card wish-login__card">
            <div class="card-body">
              <h1 id="login-title" class="card-title">Connexion</h1>
              <p class="wish-login__intro">
                Connectez-vous pour proteger votre wishlist.
              </p>

              <form class="wish-login__form" method="POST" action="{{ route('login') }}">
                @csrf

                <label class="form-control" for="email">
                  <span class="label-text">Email</span>
                  <input id="email" type="email" name="email" value="{{ old('email') }}" class="input input-bordered" autofocus />
                  @error('email') <p class="label text-error">{{ $message }}</p> @enderror
                </label>

                {{-- Jamais de old() sur un mot de passe : il ne doit pas passer par la session --}}
                <label class="form-control" for="password">
                  <span class="label-text">Mot de passe</span>
                  <input id="password" type="password" name="password" class="input input-bordered" />
                  @error('password') <p class="label text-error">{{ $message }}</p> @enderror
                </label>

                <label class="label">
                  <input type="checkbox" name="remember" value="1" class="checkbox" />
                  Se souvenir de moi
                </label>

                <button class="btn btn-primary" type="submit">
                  Se connecter
                </button>
              </form>

              @guest
                <a class="link link-primary" href="{{ route('register') }}">Créer un compte</a>
              @endguest

              <div class="divider"></div>

              <p class="wish-login__demo-title">Compte demo</p>
              <p><strong>Email:</strong> demo@wishflix.com</p>
              <p><strong>Mot de passe:</strong> demo1234</p>

              <a class="link link-primary" href="{{ route('home') }}">Retour au catalogue</a>
            </div>
          </div>
        </section>
@endsection
