
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Tozeur Fit Center')</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('fitness/css/bootstrap.min.css') }}">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ asset('fitness/lib/animate/animate.min.css') }}">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="{{ asset('fitness/lib/owlcarousel/assets/owl.carousel.min.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('fitness/css/style.css') }}">

    @stack('styles')
</head>

<body>

    <!-- Navbar -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">

                <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                    Tozeur Fit Center
                </a>

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav"
                    aria-controls="navbarNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">

                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about') }}">
                                About
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('blog') }}">
                                Blog
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact') }}">
                                Contact
                            </a>
                        </li>

                        <!-- User not authenticated -->
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    Login
                                </a>
                            </li>
                        @endguest

                        <!-- User authenticated -->
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="nav-link btn btn-link text-white text-decoration-none">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        @endauth

                    </ul>

                </div>
            </div>
        </nav>
    </header>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p class="mb-0">
                Copyright &copy; {{ date('Y') }} Tozeur Fit Center
            </p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="{{ asset('fitness/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('fitness/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('fitness/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('fitness/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('fitness/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('fitness/js/main.js') }}"></script>

    @stack('scripts')

</body>
</html>
