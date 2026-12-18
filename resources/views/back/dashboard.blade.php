@extends('back.layout.layout')

@section('content')

<div class="container-fluid py-4">

    <h1 class="mb-4">Dashboard</h1>

    <h4>Bienvenue {{ Auth::user()->name }} !</h4>

    <p>Bienvenue dans l'espace d'administration de Tozeur Fit Center.</p>

    <div class="row mt-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow p-4">
                <h4>Gestion des articles</h4>
                <p>Ajouter, modifier et supprimer les articles.</p>
                <a href="{{ route('posts.index') }}" class="btn btn-primary">
                    Gérer les articles
                </a>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow p-4">
                <h4>Gestion des témoignages</h4>
                <p>Ajouter, modifier et supprimer les témoignages.</p>
                <a href="{{ route('testimonials.index') }}" class="btn btn-success">
                    Gérer les témoignages
                </a>
            </div>
        </div>

    </div>

</div>

@endsection