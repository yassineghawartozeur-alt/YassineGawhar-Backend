```php
@extends('front.layout.layout')

@section('title', 'Accueil - Tozeur Fit Center')

@section('content')

<!-- Carousel Start -->
<div class="header-carousel owl-carousel overflow-hidden bg-dark">
    <div class="header-carousel-item hero-section">
        <div class="hero-bg-half-1"></div>
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-start">
                            <h4 class="text-primary text-uppercase fw-bold mb-4">Welcome to Tozeur Fit Center</h4>
                            <h1 class="display-1 text-white mb-4">The best gym center is now in your city</h1>
                            <p class="mb-5 fs-5">Your health is your greatest wealth. Join us and achieve your fitness goals.</p>
                            <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                <a class="btn btn-dark py-3 px-4 px-md-5 me-2" href="#"><i class="fas fa-play-circle me-2"></i> Watch Video</a>
                                <a class="btn btn-primary py-3 px-4 px-md-5 ms-2" href="{{ route('about') }}">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-carousel-item hero-section">
        <div class="hero-bg-half-2"></div>
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-start">
                            <h4 class="text-primary text-uppercase fw-bold mb-4">Welcome to Tozeur Fit Center</h4>
                            <h1 class="display-2 text-white mb-4">Stay healthy by exercising at the best gym center</h1>
                            <p class="mb-5 fs-5">Train with our professional team and discover your strength.</p>
                            <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                <a class="btn btn-dark py-3 px-4 px-md-5 me-2" href="#"><i class="fas fa-play-circle me-2"></i> Watch Video</a>
                                <a class="btn btn-primary py-3 px-4 px-md-5 ms-2" href="{{ route('about') }}">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Carousel End -->

<!-- About Start -->
<div class="container-fluid about pt-5">
    <div class="container pt-5">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-content h-100">
                    <h4 class="text-primary">About Fitness Center</h4>
                    <h1 class="display-4 text-white mb-4">We are the best at fulfilling your potential and achieving your goals.</h1>
                    <p class="mb-4">At Tozeur Fit Center, we help you improve your fitness, health and lifestyle.</p>

                    <div class="tab-class pb-4">
                        <ul class="nav d-flex mb-2">
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2 active" data-bs-toggle="pill" href="#tab-1">
                                    <span style="width: 150px;">Our Mission</span>
                                </a>
                            </li>
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2 mx-3" data-bs-toggle="pill" href="#tab-2">
                                    <span style="width: 150px;">Our Vision</span>
                                </a>
                            </li>
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2" data-bs-toggle="pill" href="#tab-3">
                                    <span style="width: 150px;">Our Goal</span>
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div id="tab-1" class="tab-pane fade show p-0 active">
                                <div class="d-flex align-items-center border-top border-bottom py-4">
                                    <span class="fas fa-rocket text-white fa-4x me-4"></span>
                                    <p class="mb-0">Our mission is to help every member reach their fitness goals.</p>
                                </div>
                            </div>

                            <div id="tab-2" class="tab-pane fade show p-0">
                                <div class="d-flex align-items-center border-top border-bottom py-4">
                                    <span class="fas fa-eye text-white fa-4x me-4"></span>
                                    <p class="mb-0">Our vision is to build a healthier and stronger community.</p>
                                </div>
                            </div>

                            <div id="tab-3" class="tab-pane fade show p-0">
                                <div class="d-flex align-items-center border-top border-bottom py-4">
                                    <span class="fas fa-bullseye text-white fa-4x me-4"></span>
                                    <p class="mb-0">Our goal is to make fitness accessible to everyone.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 align-items-center">
                        <div class="col-sm-6">
                            <a href="{{ route('contact') }}" class="btn btn-primary py-3 px-5">Make Appointment</a>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex flex-shrink-0 ps-4">
                                <a href="tel:+21600000000" class="btn btn-light btn-lg-square">
                                    <i class="fa fa-phone-alt fa-2x"></i>
                                </a>
                                <div class="d-flex flex-column ms-3">
                                    <span>Call to Our Experts</span>
                                    <a href="tel:+21600000000"><span class="text-white">Contact Us</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="about-img h-100">
                    <div class="about-img-inner d-flex h-100">
                        <img src="{{ asset('fitness/img/about-2.png') }}" class="img-fluid w-100" style="object-fit: cover;" alt="About Fitness">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Fitness Goal Start -->
<div class="container-fluid goal pt-5">
    <div class="container pt-5">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="goal-content">
                    <h4 class="text-primary">Fitness Goal</h4>
                    <h1 class="display-4 mb-4">Complete your possibilities, Achieve Your Fitness Goals.</h1>

                    <div class="goal-item d-flex p-4">
                        <div class="d-flex me-4">
                            <div class="bg-primary d-inline p-3" style="width: 80px; height: 80px;">
                                <img src="{{ asset('fitness/img/icon-1.png') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                        <div>
                            <h4>Free Fitness Training</h4>
                            <p class="text-white mb-0">Start your fitness journey with professional guidance.</p>
                        </div>
                    </div>

                    <div class="goal-item d-flex p-4 mb-4">
                        <div class="d-flex me-4">
                            <div class="bg-primary d-inline p-3" style="width: 80px; height: 80px;">
                                <img src="{{ asset('fitness/img/icon-6.png') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                        <div>
                            <h4>Cardio and Strength</h4>
                            <p class="text-white mb-0">Improve your strength and endurance with our programs.</p>
                        </div>
                    </div>

                    <div class="ms-1">
                        <a href="{{ route('about') }}" class="btn btn-primary py-3 px-5 ms-2">Read Details</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                <div class="h-100">
                    <img src="{{ asset('fitness/img/fitness-goal-banner.png') }}" class="img-fluid h-100" style="object-fit: cover;" alt="Fitness Goal">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fitness Goal End -->

<!-- Features Start -->
<div class="container-fluid feature bg-light py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Why choose us?</h4>
            <h1 class="display-4 mb-4">Our Highlights</h1>
            <p class="mb-0">Discover our services and the benefits of training with us.</p>
        </div>

        <div class="feature-carousel owl-carousel">
            @foreach ([
                ['feature-1.jpg', 'Work Your Butt Off'],
                ['feature-2.jpg', 'Get In The Groove'],
                ['feature-3.jpg', 'It Is More Than A Game'],
                ['feature-4.jpg', 'Get Fit Do Not Quit']
            ] as $feature)
                <div class="feature-item wow fadeInUp">
                    <div class="feature-img">
                        <img src="{{ asset('fitness/img/'.$feature[0]) }}" class="img-fluid w-100" alt="">
                    </div>
                    <div class="feature-content p-4">
                        <h4 class="mb-3">{{ $feature[1] }}</h4>
                        <p class="mb-4">Discover our fitness programs and improve your health.</p>
                        <a href="{{ route('about') }}" class="btn btn-primary py-2 px-4">Read More</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Features End -->

<!-- Courses Start -->
<div class="container-fluid courses overflow-hidden py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Our Courses</h4>
            <h1 class="display-4 text-white mb-4">Our Fitness Classes</h1>
            <p class="text-white mb-0">Choose the training program that suits your goals.</p>
        </div>

        <div class="row gy-4 gx-0 justify-content-center">
            @foreach ([
                ['icon-1.png', 'Gym Fitness Class'],
                ['icon-2.png', 'Power Lifting Class'],
                ['icon-3.png', 'Body Building Class'],
                ['icon-4.png', 'Aerobics & Skipping Class'],
                ['icon-5.png', 'Boxing Class'],
                ['icon-6.png', 'Cardio Class']
            ] as $course)
                <div class="col-md-6 col-lg-4 wow fadeInUp">
                    <div class="courses-item">
                        <div class="courses-item-inner p-4">
                            <div class="d-flex justify-content-between mb-4">
                                <div class="courses-icon-img p-3">
                                    <img src="{{ asset('fitness/img/'.$course[0]) }}" class="img-fluid" alt="">
                                </div>
                                <div class="data-info d-flex flex-column">
                                    <div class="courses-trainer d-flex align-items-center mb-1">
                                        <div class="me-2" style="width: 25px; height: 25px;">
                                            <img src="{{ asset('fitness/img/testimonial-3.jpg') }}" class="img-fluid" alt="">
                                        </div>
                                        <p class="mb-0">Tozeur Fit Center</p>
                                    </div>
                                    <div class="courses-date">
                                        <p class="mb-1">Date: Saturday</p>
                                        <p class="mb-0">Time: 06.00 - 07.00</p>
                                    </div>
                                </div>
                            </div>

                            <a href="#" class="d-inline-block h4 mb-3">{{ $course[1] }}</a>
                            <p class="mb-4">Join our training classes and improve your fitness.</p>
                            <a href="{{ route('contact') }}" class="btn btn-primary py-2 px-4">Read More</a>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="col-12 text-center wow fadeInUp">
                <a href="{{ route('contact') }}" class="btn btn-primary py-3 px-5">More Courses</a>
            </div>
        </div>
    </div>
</div>
<!-- Courses End -->

<!-- Blog Start -->
<div class="container-fluid blog py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Our Blogs</h4>
            <h1 class="display-4 mb-4">Check Out Our Latest Stories</h1>
            <p class="mb-0">Read our latest news and fitness tips.</p>
        </div>

        <div class="blog-carousel owl-carousel">
            @foreach ([
                ['feature-4.jpg', 'Full Body Home Workout'],
                ['feature-3.jpg', '31-Day Fitness Calendar'],
                ['feature-2.jpg', 'At Home Ab Workout'],
                ['feature-1.jpg', 'Fitness and Healthy Lifestyle']
            ] as $post)
                <div class="blog-item wow fadeInUp">
                    <div class="blog-img p-4 pb-0">
                        <a href="{{ route('blog') }}">
                            <img src="{{ asset('fitness/img/'.$post[0]) }}" class="img-fluid w-100" alt="">
                        </a>
                    </div>
                    <div class="blog-content p-4">
                        <div class="blog-comment d-flex justify-content-between py-2 px-3 mb-4">
                            <div class="small"><span class="fa fa-user text-primary me-2"></span> Tozeur Fit Center</div>
                            <div class="small"><span class="fa fa-calendar text-primary me-2"></span> {{ date('d M Y') }}</div>
                        </div>
                        <a href="{{ route('blog') }}" class="h4 d-inline-block mb-3">{{ $post[1] }}</a>
                        <p class="mb-3">Discover useful fitness advice and healthy lifestyle tips.</p>
                        <a href="{{ route('blog') }}" class="btn btn-dark py-2 px-4 ms-2">Read More <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Blog End -->

<!-- Explore Fitness Start -->
<div class="container-fluid explore py-5 wow zoomIn" data-wow-delay="0.2s">
    <div class="container py-5 text-center">
        <h1 class="display-1 text-white mb-0">Explore Tozeur Fit Center</h1>
        <a class="btn btn-primary py-3 px-4 px-md-5 me-2" href="https://www.youtube.com/embed/DWRcNpR6Kdc">
            <i class="fas fa-play-circle me-2"></i> Watch Video
        </a>
    </div>
</div>
<!-- Explore Fitness End -->

<!-- Team Start -->
<div class="container-fluid team py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Our Trainers</h4>
            <h1 class="display-4 mb-4">Meet Our Amazing Team</h1>
            <p class="mb-0">Meet our professional fitness trainers.</p>
        </div>

        <div class="row gy-5 gy-lg-4 gx-4">
            @foreach ([
                ['team-1.jpg', 'Trainer One'],
                ['team-2.jpg', 'Trainer Two'],
                ['team-3.jpg', 'Trainer Three'],
                ['team-4.jpg', 'Trainer Four']
            ] as $trainer)
                <div class="col-md-6 col-lg-3 wow fadeInUp">
                    <div class="team-item">
                        <div class="team-img">
                            <img src="{{ asset('fitness/img/'.$trainer[0]) }}" class="img-fluid w-100" alt="Trainer">
                            <div class="team-icon">
                                <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="team-content">
                            <h4>{{ $trainer[1] }}</h4>
                            <p class="mb-0">Fitness Trainer</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Team End -->

<!-- Testimonial Start -->
<div class="container-fluid testimonial bg-dark py-5" style="margin-bottom: 90px;">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Testimonials</h4>
            <h1 class="display-4 text-white">What Our Customers Are Saying</h1>
        </div>

        <div class="testimonial-carousel owl-carousel wow fadeInUp" data-wow-delay="0.2s">
            @foreach ([
                ['testimonial-1.jpg', 'Client One'],
                ['testimonial-2.jpg', 'Client Two'],
                ['testimonial-3.jpg', 'Client Three']
            ] as $testimonial)
                <div class="testimonial-item mx-auto" style="max-width: 900px;">
                    <span class="fa fa-quote-left fa-3x quote-icon"></span>
                    <div class="testimonial-img mb-4">
                        <img src="{{ asset('fitness/img/'.$testimonial[0]) }}" class="img-fluid" alt="Client">
                    </div>
                    <p class="fs-4 text-white mb-4">Tozeur Fit Center helped me improve my fitness and achieve my goals.</p>
                    <div class="d-block">
                        <h4 class="text-white">{{ $testimonial[1] }}</h4>
                        <p class="m-0 pb-3">Client</p>
                        <div class="d-flex">
                            <i class="fas fa-star text-primary"></i>
                            <i class="fas fa-star text-primary"></i>
                            <i class="fas fa-star text-primary"></i>
                            <i class="fas fa-star text-primary"></i>
                            <i class="fas fa-star text-white"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Testimonial End -->

@endsection
```