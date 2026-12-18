@extends('front.layout.layout')

@section('content')
<!-- Section Services (تقدر تزيد هنا خدماتك) -->
<div class="container py-5">
    <h1 class="mb-4">Nos Services</h1>
    <p>Découvrez nos services de vente et de fabrication de meubles à Tozeur.</p>
</div>

<!-- Section Posts (Articles) -->
<div class="blog-section py-5">
    <div class="container">
        <h2 class="section-title mb-4">Articles récents</h2>
        <div class="row">
            @forelse($posts as $post)
                <div class="col-12 col-sm-6 col-md-4 mb-4">
                    <div class="post-entry">
                        <a href="#" class="post-thumbnail">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="img-fluid">
                        </a>
                        <div class="post-content-entry">
                            <h3><a href="#">{{ $post->title }}</a></h3>
                            <div class="meta">
                                <span>par <strong>{{ $post->author }}</strong></span>
                                <span>le {{ $post->created_at->format('d/m/Y') }}</span>
                            </div>
                            <p>{{ $post->description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p>Aucun article disponible pour le moment.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Section Testimonials (Témoignages) -->
<div class="testimonial-section py-5">
    <div class="container">
        <h2 class="section-title text-center mb-4">Témoignages</h2>
        <div class="row">
            @forelse($testimonials as $testimonial)
                <div class="col-md-4 mb-4 text-center">
                    <blockquote>
                        <p>&ldquo;{{ $testimonial->description }}&rdquo;</p>
                    </blockquote>
                    <div class="author-info">
                        <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="img-fluid rounded-circle mb-2" style="width: 80px; height: 80px; object-fit: cover;">
                        <h5 class="font-weight-bold mb-0">{{ $testimonial->name }}</h5>
                        <span class="position d-block">{{ $testimonial->job }}</span>
                    </div>
                </div>
            @empty
                <p class="text-center">Aucun témoignage disponible pour le moment.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection