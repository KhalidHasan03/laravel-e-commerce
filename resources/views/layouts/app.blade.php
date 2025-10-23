<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Loader CSS (placed in head so it appears immediately) -->
    <style>
        /* Fullscreen overlay */
        #page-loader {
            position: fixed;
            inset: 0; /* top:0; right:0; bottom:0; left:0; */
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            z-index: 99999;
            transition: opacity 300ms ease, visibility 300ms ease;
            opacity: 1;
            visibility: visible;
        }

        /* Breathing dot */
        #page-loader .breath {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #3498db;
            animation: breathe 1.6s ease-in-out infinite;
            box-shadow: 0 0 20px rgba(52,152,219,0.35);
        }

        @keyframes breathe {
            0%, 100% { transform: scale(1); opacity: 0.85; }
            50%     { transform: scale(1.28); opacity: 1; }
        }

        /* Fade-out state */
        #page-loader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <!-- Preloader: keep this right after <body> -->
    <div id="page-loader" aria-hidden="true">
        <div class="breath" role="status" aria-label="loading"></div>
    </div>

    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <!-- Loader script: hide the loader once page is loaded -->
    <script>
        (function () {
            const loader = document.getElementById('page-loader');
            if (!loader) return;

            // Hide when page fully loaded
            window.addEventListener('load', () => {
                setTimeout(() => loader.classList.add('hidden'), 120);
            });

            // Handle bfcache / back-forward cache
            window.addEventListener('pageshow', (event) => {
                if (event.persisted) {
                    loader.classList.add('hidden');
                }
            });

            // Safety for already-interactive documents
            if (document.readyState === 'complete' || document.readyState === 'interactive') {
                setTimeout(() => loader.classList.add('hidden'), 120);
            }
        })();
    </script>
</body>
</html>
    