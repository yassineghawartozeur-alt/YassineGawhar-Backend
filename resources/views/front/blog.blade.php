
@extends('front.layout.layout')

@section('title', 'Blog - Tozeur Fit Center')

@section('content')

<div class="container py-5">

    <h1 class="text-center mb-5">Our Blog</h1>

    <!-- Posts -->
    <h2>Latest Posts</h2>

    <div class="row">

        <div class="col-md-4">
            <div class="card">
                <img src="{{ asset('fitness/img/blog-1.jpg') }}"
                     class="card-img-top" alt="Blog">

                <div class="card-body">
                    <h5>Fitness Training</h5>
                    <p>Discover our fitness programs.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Testimonials -->
    <h2 class="mt-5">Testimonials</h2>

    <div class="row">

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Ahmed</h5>
                <p>Excellent fitness center!</p>
            </div>
        </div>

    </div>

</div>

@endsection
