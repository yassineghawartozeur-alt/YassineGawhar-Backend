
@extends('back.layout.layout')

@section('title', 'Détail du témoignage')

@section('content')

<h2 class="mb-4">Détail du témoignage</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <h3>{{ $testimonial->name }}</h3>

        <p>
            <strong>Profession :</strong>
            {{ $testimonial->job }}
        </p>

        <p>
            <strong>Description :</strong>
        </p>

        <p>{{ $testimonial->description }}</p>

        <p><strong>Image :</strong></p>

        <img src="{{ asset('storage/'.$testimonial->image) }}"
             class="img-fluid mb-3"
             style="max-width: 300px;"
             alt="Image du témoignage">

        <p>
            <strong>Date de création :</strong>
            {{ $testimonial->created_at->format('d/m/Y H:i') }}
        </p>

        <a href="{{ route('testimonials.edit', $testimonial->id) }}"
           class="btn btn-warning">
            Modifier
        </a>

        <a href="{{ route('testimonials.index') }}"
           class="btn btn-secondary">
            Retour
        </a>

    </div>
</div>

@endsection
