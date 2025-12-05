@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="form-container">
    <h2>Créer un compte</h2>
    <form action="{{ route('register.post')}}" method="post">
      @csrf
      <div class="form-group">
        <label for="firstname">Prénom</label>
        <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>
      </div>

      <div class="form-group">
        <label for="lastname">Nom</label>
        <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
      </div>

      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" placeholder="exemple@gmail.com" required>
      </div>

      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
      </div>
      <div class="form-group">
    <label for="password_confirmation">Confirmez le mot de passe</label>
    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmez le mot de passe" required>
    </div>

      <button type="submit" class="btn">S’inscrire</button>

      <div class="text-center">
       <p>Déjà un compte ? <a href="{{ route('login')}}">Se connecter</a></p> 
      </div>
    </form>
    <!-- Afficher les erreurs -->
@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Message succès -->
@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif
  </div>
@endsection