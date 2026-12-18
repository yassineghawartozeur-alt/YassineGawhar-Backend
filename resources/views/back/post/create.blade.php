
@extends('back.layout.layout')

@section('title', 'Ajouter un article')

@section('content')

<h2 class="mb-4">Ajouter un article</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('posts.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title"
               class="form-control"
               value="{{ old('title') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Auteur</label>
        <input type="text" name="author"
               class="form-control"
               value="{{ old('author') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="5">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Image (JPEG ou PNG - 2 Mo maximum)</label>
        <input type="file" name="image"
               class="form-control"
               accept=".jpg,.jpeg,.png">
    </div>

    <button type="submit" class="btn btn-primary">
        Enregistrer
    </button>

    <a href="{{ route('posts.index') }}"
       class="btn btn-secondary">
        Retour
    </a>

</form>

@endsection
