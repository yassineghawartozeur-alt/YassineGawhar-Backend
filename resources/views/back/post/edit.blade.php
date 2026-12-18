
@extends('back.layout.layout')

@section('title', 'Modifier un article')

@section('content')

<h2 class="mb-4">Modifier un article</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('posts.update', $post->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title"
               class="form-control"
               value="{{ old('title', $post->title) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Auteur</label>
        <input type="text" name="author"
               class="form-control"
               value="{{ old('author', $post->author) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="5">{{ old('description', $post->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Image actuelle</label><br>

        <img src="{{ asset('storage/'.$post->image) }}"
             width="120" alt="Image actuelle">
    </div>

    <div class="mb-3">
        <label class="form-label">Nouvelle image (facultatif)</label>
        <input type="file" name="image"
               class="form-control"
               accept=".jpg,.jpeg,.png">
    </div>

    <button type="submit" class="btn btn-primary">
        Enregistrer les modifications
    </button>

    <a href="{{ route('posts.index') }}"
       class="btn btn-secondary">
        Retour
    </a>

</form>

@endsection
