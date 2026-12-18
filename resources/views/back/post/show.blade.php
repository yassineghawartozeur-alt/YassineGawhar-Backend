
@extends('back.layout.layout')

@section('title', 'Détail de l’article')

@section('content')

<h2 class="mb-4">Détail de l’article</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <h3>{{ $post->title }}</h3>

        <p>
            <strong>Auteur :</strong>
            {{ $post->author }}
        </p>

        <p>
            <strong>Description :</strong>
        </p>

        <p>{{ $post->description }}</p>

        <p><strong>Image :</strong></p>

        <img src="{{ asset('storage/'.$post->image) }}"
             class="img-fluid mb-3"
             style="max-width: 300px;"
             alt="Image de l'article">

        <p>
            <strong>Date de création :</strong>
            {{ $post->created_at->format('d/m/Y H:i') }}
        </p>

        <a href="{{ route('posts.edit', $post->id) }}"
           class="btn btn-warning">
            Modifier
        </a>

        <a href="{{ route('posts.index') }}"
           class="btn btn-secondary">
            Retour
        </a>

    </div>
</div>

@endsection
