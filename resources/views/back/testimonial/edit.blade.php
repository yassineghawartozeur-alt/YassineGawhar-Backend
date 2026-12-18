
@extends('back.layout.layout')

@section('title', 'Modifier un témoignage')

@section('content')

<h2 class="mb-4">Modifier un témoignage</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('testimonials.update', $testimonial->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name', $testimonial->name) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Profession</label>
        <input type="text" name="job"
               class="form-control"
               value="{{ old('job', $testimonial->job) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description (100 caractères maximum)</label>
        <textarea name="description"
                  class="form-control"
                  rows="4"
                  maxlength="100">{{ old('description', $testimonial->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Image actuelle</label><br>

        <img src="{{ asset('storage/'.$testimonial->image) }}"
             width="120" alt="Image actuelle">
    </div>

    <div class="mb-3">
        <label class="form-label">Nouvelle image (facultatif)</label>
        <input type="file" name="image"
               class="form-control"
               accept=".jpg,.jpeg,.png,.svg">
    </div>

    <button type="submit" class="btn btn-primary">
        Enregistrer les modifications
    </button>

    <a href="{{ route('testimonials.index') }}"
       class="btn btn-secondary">
        Retour
    </a>

</form>

@endsection
