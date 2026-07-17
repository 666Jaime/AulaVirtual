<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aula Virtual')</title>
    <link rel="stylesheet" href="{{ asset('css/aula-virtual.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="navbar__brand">
            <a href="{{ route('inicio') }}" class="navbar__logo">Aula Virtual</a>
        </div>

        <button class="navbar__toggle" id="navbarToggle" type="button" aria-label="Abrir menú">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="navbar__menu" id="navbarMenu">
            <a href="{{ route('inicio') }}" class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}">Inicio</a>
            <a href="{{ route('entregas.index') }}" class="nav-link {{ request()->routeIs('entregas.index') ? 'active' : '' }}">Filtro de Entregas</a>
            <a href="{{ route('reportes.index') }}" class="nav-link {{ request()->routeIs('reportes.index') ? 'active' : '' }}">Reportes</a>
            <a href="{{ route('ranking.index') }}" class="nav-link {{ request()->routeIs('ranking.index') ? 'active' : '' }}">Ranking</a>
        </div>
    </nav>

    <main class="app-shell">
        @if (session('success'))
            <div class="flash-message flash-success">
                <strong>Éxito:</strong> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="flash-message flash-error">
                <strong>Error:</strong> {{ session('error') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="flash-message flash-warning">
                <strong>Advertencia:</strong> {{ session('warning') }}
            </div>
        @endif

        @if (session('info'))
            <div class="flash-message flash-info">
                <strong>Información:</strong> {{ session('info') }}
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="footer">
        <div class="footer__content">
            <p><strong>Sistema Aula Virtual</strong></p>
            <p>Laravel 12 · PHP 8 · Programación Web</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleButton = document.getElementById('navbarToggle');
            const navbarMenu = document.getElementById('navbarMenu');

            if (toggleButton && navbarMenu) {
                toggleButton.addEventListener('click', function () {
                    navbarMenu.classList.toggle('is-open');
                });
            }
        });
    </script>
</body>
</html>
