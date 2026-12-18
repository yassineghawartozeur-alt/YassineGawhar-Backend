
@extends('back.layout.layout')

@section('title', 'Ajouter un témoignage')

@section('content')

<h2 class="mb-4">Ajouter un témoignage</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('testimonials.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Profession</label>
        <input type="text" name="job"
               class="form-control"
               value="{{ old('job') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description (100 caractères maximum)</label>
        <textarea name="description"
                  class="form-control"
                  rows="4"
                  maxlength="100">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Image (JPEG, PNG ou SVG - 1 Mo maximum)</label>
        <input type="file" name="image"
               class="form-control"
               accept=".jpg,.jpeg,.png,.svg">
    </div>

    <button type="submit" class="btn btn-primary">
        Enregistrer
    </button>

    <a href="{{ route('testimonials.index') }}"
       class="btn btn-secondary">
        Retour
    </a>

</form>

@endsection
