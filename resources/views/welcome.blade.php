<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>MarkSmart Rwanda</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        
        <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                font-family: 'Figtree', sans-serif;
                background-color: #f8f9fa;
            }
            .hero-section {
                background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
                color: white;
                padding: 100px 0;
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="#">MarkSmart Rwanda</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item">
                                    <a href="{{ url('/home') }}" class="nav-link fw-semibold">Dashboard</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link fw-semibold">Log in</a>
                                </li>

                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a href="{{ route('register') }}" class="btn btn-primary ms-2">Register</a>
                                    </li>
                                @endif
                            @endauth
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <header class="hero-section text-center">
            <div class="container">
                <h1 class="display-4 fw-bold mb-4">AI-Powered Exam Marking for Rwanda</h1>
                <p class="lead mb-5">Streamline assessment, automate grading, and generate instant reports with our intelligent platform.</p>
                @auth
                    <a href="{{ url('/home') }}" class="btn btn-light btn-lg px-5 fw-bold text-primary">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg px-5 fw-bold text-primary">Get Started</a>
                @endauth
            </div>
        </header>

        <section class="py-5">
            <div class="container">
                <div class="row g-4 text-center">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-3">For Teachers</h3>
                                <p class="text-muted">Create assessments, upload student scripts, and let AI handle the initial grading. Review and approve marks effortlessly.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-3">For Students</h3>
                                <p class="text-muted">Access your results instantly, download detailed report slips, and track your academic progress over time.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-3">Smart Reporting</h3>
                                <p class="text-muted">Generate comprehensive analytics and printable result slips with just a few clicks.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-white py-4 mt-auto border-top">
            <div class="container text-center text-muted">
                <p class="mb-0">&copy; {{ date('Y') }} MarkSmart Rwanda. All rights reserved.</p>
            </div>
        </footer>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
