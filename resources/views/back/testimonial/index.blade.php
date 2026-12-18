
@extends('back.layout.layout')

@section('title', 'Gestion des Témoignages')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Témoignages</h2>

    <a href="{{ route('testimonials.create') }}" class="btn btn-primary">
        Ajouter un témoignage
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($testimonials->count() > 0)

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Profession</th>
            <th>Description</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($testimonials as $testimonial)
            <tr>
                <td>{{ $testimonial->id }}</td>
                <td>{{ $testimonial->name }}</td>
                <td>{{ $testimonial->job }}</td>
                <td>{{ $testimonial->description }}</td>

                <td>
                    <img src="{{ asset('storage/'.$testimonial->image) }}"
                         width="70" alt="Image">
                </td>

                <td>
                    <a href="{{ route('testimonials.show', $testimonial->id) }}"
                       class="btn btn-info btn-sm">Voir</a>

                    <a href="{{ route('testimonials.edit', $testimonial->id) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('testimonials.destroy', $testimonial->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous supprimer ce témoignage ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $testimonials->links() }}

@else
    <div class="alert alert-info">
        Aucun témoignage disponible.
    </div>
@endif

@endsection
