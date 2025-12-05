@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div style="padding: 2rem;">
    <h1>Bienvenue sur votre dashboard, {{ Auth::user()->prenom }} !</h1>
    <p>Vous êtes maintenant connecté(e).</p>
</div>
@endsection
