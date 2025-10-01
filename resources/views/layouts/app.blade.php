<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'LegalConnect') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,300;0,400;0,600;1,300&display=swap" rel="stylesheet">
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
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
    <body class="font-sans antialiased">
        <!-- Navigation -->
        <x-app-navbar />

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Bootstrap JS Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
