@extends('layouts.app')

@section('title', 'connexion')

@section('content')
  <div class="form-container">
    <h2>Connexion</h2>
    <form action="{{ route('login.post')}}" method="post">
        @csrf
      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" placeholder="exemple@gmail.com" required>
      </div>

      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
      </div>

      <button type="submit" class="btn">Se connecter</button>

      <div class="text-center">
        <p>Pas encore de compte ? <a href="{{ route('register')}}">Créer un compte</a></p>
      </div>
    </form>
    @if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif
  </div>
@endsection