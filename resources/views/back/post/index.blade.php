
@extends('back.layout.layout')

@section('title', 'Gestion des articles')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des articles</h2>

    <a href="{{ route('posts.create') }}" class="btn btn-primary">
        Ajouter un article
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($posts->count() > 0)

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->author }}</td>
                <td>
                    <img src="{{ asset('storage/'.$post->image) }}"
                         width="80" alt="Image">
                </td>
                <td>
                    <a href="{{ route('posts.show', $post->id) }}"
                       class="btn btn-info btn-sm">Voir</a>

                    <a href="{{ route('posts.edit', $post->id) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('posts.destroy', $post->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous supprimer cet article ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $posts->links() }}

@else
    <div class="alert alert-info">
        Aucun article disponible.
    </div>
@endif

@endsection
