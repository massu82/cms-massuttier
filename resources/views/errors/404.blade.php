@extends('layouts.front')

@section('title', 'Página no encontrada')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <div class="mb-8">
            <h1 class="text-6xl font-extrabold text-gray-800">404</h1>
            <p class="text-lg text-gray-600 mt-4">Lo sentimos, la página que buscas no existe o fue movida.</p>
        </div>

        <a href="{{ url('/') }}"
           class="inline-block px-6 py-3 bg-black text-white rounded-lg hover:bg-gray-900 transition">
            Volver al inicio
        </a>
    </section>
@endsection
