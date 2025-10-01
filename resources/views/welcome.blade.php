<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Book appointments with experienced lawyers easily and quickly.">
        <title>LegalConnect - Expert Legal Services</title>
        
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,300;0,400;0,600;1,300&display=swap" rel="stylesheet">
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        
        <!-- Custom CSS -->
        <style>
            :root {
                --primary: #2B4B80;
                --secondary: #4A90E2;
                --accent: rgb(60, 19, 206);
            }
            
            body {
                font-family: 'Karla', sans-serif;
                color: #333;
                line-height: 1.7;
                padding-top: 0;
            }
            
            .navbar {
                background: white;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                padding: 15px 0;
                z-index: 1030;
            }
            
            .navbar-brand {
                font-size: 28px;
                font-weight: 700;
                color: var(--primary) !important;
            }
            
            .navbar-brand i {
                color: var(--accent);
            }
            
            .nav-link {
                font-weight: 500;
                color: #333 !important;
                padding: 8px 15px !important;
                margin: 0 5px;
                border-radius: 4px;
            }
            
            .nav-link:hover, .nav-link.active {
                color: var(--accent) !important;
                background: rgba(60, 19, 206, 0.1);
            }
            
            .dropdown-menu {
                border: none;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                border-radius: 8px;
                padding: 10px 0;
            }
            
            .dropdown-item {
                padding: 8px 20px;
                color: #333;
                font-size: 0.9rem;
            }
            
            .dropdown-item:hover {
                background: rgba(60, 19, 206, 0.1);
                color: var(--accent);
            }
            
            .dropdown-divider {
                margin: 0.5rem 0;
            }
            
            .hero {
                background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                padding: 100px 0;
                color: white;
            }
            
            .btn-primary {
                background: var(--accent);
                color: white;
                padding: 12px 30px;
                border-radius: 30px;
                font-weight: 600;
                transition: all 0.3s;
                border: none;
            }
            
            .btn-primary:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
                background: var(--accent);
                opacity: 0.9;
            }
            
            .section {
                padding: 100px 0;
            }
            
            .feature-icon {
                width: 70px;
                height: 70px;
                background: rgba(74, 144, 226, 0.1);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 25px;
                font-size: 28px;
                color: var(--secondary);
            }
            
            footer {
                background: #1a1a2e;
                color: rgba(255,255,255,0.7);
                padding: 50px 0 20px;
            }
            
            /* Responsive adjustments */
            @media (max-width: 991.98px) {
                .navbar-collapse {
                    background: white;
                    padding: 20px;
                    border-radius: 8px;
                    margin-top: 10px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                }
                
                .nav-item {
                    margin: 5px 0;
                }
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <x-app-navbar />

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#services">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#how-it-works">How It Works</a>
                        </li>
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item">
                                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link">Log in</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item ms-lg-3">
                                        <a href="{{ route('register') }}" class="btn btn-primary">
                                            Get Started
                                        </a>
                                    </li>
                                @endif
                            @endauth
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero" id="home">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold mb-4">Expert Legal Consultation When You Need It</h1>
                        <p class="lead mb-5">Connect with experienced lawyers and book appointments easily. Fast, secure, and confidential legal services from the comfort of your home.</p>
                        <div class="d-flex gap-3">
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                Get Started
                            </a>
                            <a href="#how-it-works" class="btn btn-outline-light">
                                How It Works
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-lg-block">
                        <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Legal Consultation" class="img-fluid rounded-3 shadow">
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="section bg-light" id="services">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">Our Legal Services</h2>
                    <p class="lead text-muted">Professional legal assistance for all your needs</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center p-4">
                                <div class="feature-icon">
                                    <i class="bi-briefcase"></i>
                                </div>
                                <h4 class="mb-3">Business Law</h4>
                                <p class="text-muted">Expert legal advice for your business needs, from startups to established companies.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center p-4">
                                <div class="feature-icon">
                                    <i class="bi-people"></i>
                                </div>
                                <h4 class="mb-3">Family Law</h4>
                                <p class="text-muted">Compassionate legal support for family matters including divorce and custody.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center p-4">
                                <div class="feature-icon">
                                    <i class="bi-house-door"></i>
                                </div>
                                <h4 class="mb-3">Real Estate</h4>
                                <p class="text-muted">Professional assistance with property transactions and real estate law.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="section" id="how-it-works">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="How It Works" class="img-fluid rounded-3 shadow">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="fw-bold mb-4">How It Works</h2>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold">1</span>
                                </div>
                            </div>
                            <div>
                                <h4 class="h5">Create Your Account</h4>
                                <p class="text-muted mb-0">Sign up for free and complete your profile in minutes.</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold">2</span>
                                </div>
                            </div>
                            <div>
                                <h4 class="h5">Book a Consultation</h4>
                                <p class="text-muted mb-0">Choose a lawyer and schedule a consultation at your convenience.</p>
                            </div>
                        </div>
                        
                        <div class="d-flex">
                            <div class="me-4">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold">3</span>
                                </div>
                            </div>
                            <div>
                                <h4 class="h5">Get Legal Help</h4>
                                <p class="text-muted mb-0">Connect with your lawyer online and get the legal assistance you need.</p>
                            </div>
                        </div>
                        
                        <div class="mt-5">
                            <a href="{{ route('register') }}" class="btn btn-primary">Get Started Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-5 bg-primary text-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <h3 class="mb-0">Ready to speak with a lawyer?</h3>
                        <p class="mb-0">Book your consultation today and get the legal help you need.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('register') }}" class="btn btn-light text-primary">Book a Consultation</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <a href="{{ url('/') }}" class="footer-logo">
                            <i class="bi-scale"></i> LegalConnect
                        </a>
                        <p class="mt-3">Connecting you with experienced legal professionals for all your legal needs.</p>
                        <div class="social-links mt-4">
                            <a href="#"><i class="bi-facebook"></i></a>
                            <a href="#"><i class="bi-twitter"></i></a>
                            <a href="#"><i class="bi-linkedin"></i></a>
                            <a href="#"><i class="bi-instagram"></i></a>
                        </div>
                    </div>
                    
                    <div class="col-lg-2 col-md-4">
                        <h4>Quick Links</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#home">Home</a></li>
                            <li class="mb-2"><a href="#services">Services</a></li>
                            <li class="mb-2"><a href="#how-it-works">How It Works</a></li>
                            <li class="mb-2"><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-lg-3 col-md-4">
                        <h4>Our Services</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#">Business Law</a></li>
                            <li class="mb-2"><a href="#">Family Law</a></li>
                            <li class="mb-2"><a href="#">Real Estate</a></li>
                            <li class="mb-2"><a href="#">Criminal Defense</a></li>
                            <li><a href="#">Estate Planning</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-lg-3 col-md-4">
                        <h4>Contact Us</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi-geo-alt me-2"></i> 123 Legal St, City, Country</li>
                            <li class="mb-2"><i class="bi-telephone me-2"></i> +1 234 567 8900</li>
                            <li class="mb-2"><i class="bi-envelope me-2"></i> info@legalconnect.com</li>
                        </ul>
                    </div>
                </div>
                
                <div class="copyright text-center mt-5 pt-4">
                    <p class="mb-0">&copy; {{ date('Y') }} LegalConnect. All rights reserved.</p>
                </div>
            </div>
        </footer>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
