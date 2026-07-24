<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .sidebar {
                min-width: 250px;
                max-width: 250px;
                height: 100vh;
                transition: margin-left 0.3s ease;
            }
            @media (min-width: 768px) {
                .sidebar.toggled {
                    margin-left: -250px;
                }
            }
            @media (max-width: 767.98px) {
                .sidebar {
                    position: fixed;
                    z-index: 1050;
                    margin-left: -250px;
                }
                .sidebar.toggled {
                    margin-left: 0;
                }
            }
            .content-wrapper {
                transition: margin-left 0.3s ease;
                min-width: 0;
            }
        </style>
    </head>
    <body class="bg-light font-sans antialiased">
        <div x-data="{ toggled: false }" class="d-flex vh-100 overflow-hidden">
            
            <!-- Sidebar -->
            @include('layouts.navigation')

            <!-- Main Content Area -->
            <div class="content-wrapper flex-grow-1 d-flex flex-column w-100 overflow-auto">
                
                <!-- Top Navbar -->
                <nav class="navbar navbar-light bg-white border-bottom px-3 py-2 sticky-top">
                    <div class="d-flex align-items-center w-100">
                        <!-- Toggle Button -->
                        <button @click="toggled = !toggled" class="btn btn-outline-secondary border-0 me-3">
                            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>


                    </div>
                </nav>

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow-sm border-bottom">
                        <div class="container-fluid py-3 px-4">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-grow-1 p-4">
                    {{ $slot }}
                </main>
            </div>
            
            <!-- Mobile Overlay -->
            <div x-show="toggled" @click="toggled = false" x-transition.opacity class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-md-none" style="z-index: 1040; display: none;"></div>
        </div>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmxc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>
