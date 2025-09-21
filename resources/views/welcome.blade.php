<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Bangla Puzzle Store</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        {{-- Top navigation/auth links --}}
        @if (Route::has('login'))
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container">
                    <a class="navbar-brand fw-bold" href="#">Bangla Puzzle Store</a>

                    <div class="collapse navbar-collapse justify-content-end">
                        <ul class="navbar-nav">
                            @auth
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/categories') }}">Categories</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Log in</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                                    </li>
                                @endif
                            @endauth
                        </ul>
                    </div>
                </div>
            </nav>

            {{-- Hero --}}
            <header class="hero text-white d-flex align-items-center" style="min-height:60vh;">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-7">
                            <h1 class="display-4 fw-bold">Discover Handpicked Puzzles</h1>
                            <p class="lead my-4">Curated puzzles for all ages — brain teasers, logic games and beautiful designs from Bangla creators.</p>
                            <p>
                                <a href="{{ route('categories.index') }}" class="btn btn-primary btn-lg me-2">Shop Now</a>
                                <a href="#features" class="btn btn-hero-outline btn-lg">Explore Features</a>
                            </p>
                        </div>
                        <div class="col-12 col-md-5 d-none d-md-flex align-items-center justify-content-center">
                            <div class="hero-icon rounded-circle shadow-lg d-flex align-items-center justify-content-center">
                                <div class="display-2">🧩</div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Features section --}}
            <section id="features" class="py-5 bg-white">
                <div class="container">
                    <div class="text-center mb-4">
                        <h2 class="h3">Why choose us</h2>
                        <p class="text-muted">Quality puzzles, fast shipping and great customer service.</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-12 col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3 display-6 text-primary">🧩</div>
                                    <h5 class="card-title">Curated Collection</h5>
                                    <p class="card-text text-muted">Handpicked puzzles across categories and difficulty levels.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3 display-6 text-primary">🚚</div>
                                    <h5 class="card-title">Fast Delivery</h5>
                                    <p class="card-text text-muted">Reliable shipping across the country with careful packaging.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3 display-6 text-primary">⭐</div>
                                    <h5 class="card-title">Trusted Sellers</h5>
                                    <p class="card-text text-muted">Support local creators and verified sellers.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Footer --}}
            <footer class="py-4 bg-light mt-5">
                <div class="container text-center">
                    <p class="mb-0 text-muted">© {{ date('Y') }} Bangla Puzzle Store — All rights reserved.</p>
                </div>
            </footer>
        @endif
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
