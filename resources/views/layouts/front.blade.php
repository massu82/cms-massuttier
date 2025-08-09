<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @yield('head')
</head>
<body class="antialiased text-gray-800">
<!-- Navbar -->
<header class="sticky top-0 bg-white/80 backdrop-blur border-b z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}" class="font-bold">{{ config('app.name') }}</a>
        <nav class="hidden md:flex items-center gap-6">
            <a href="#servicios" class="hover:text-gray-900">Servicios</a>
            <a href="#portafolio" class="hover:text-gray-900">Portafolio</a>
            <a href="#clientes" class="hover:text-gray-900">Clientes</a>
            @auth
                <a href="{{ route('admin.portafolios.index') }}" class="px-3 py-1 border rounded">Admin</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="border-t mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 text-sm text-gray-500">
        © {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.
    </div>
</footer>
</body>
</html>
