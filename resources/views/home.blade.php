@extends('layouts.front')

@section('title', 'Freelancer Web — Portafolio y Servicios')

@section('content')

    @include('components.hero', [
        'title' => 'Sitios web que convierten.',
        'subtitle' => 'Desarrollo con Laravel, SEO técnico y contenido que posiciona.',
        'ctaText' => 'Pide una cotización',
        'ctaHref' => '#contacto',
        'image' => null
    ])

    @include('components.section', [
        'id' => 'servicios',
        'title' => 'Servicios',
        'subtitle' => 'Lo que puedo hacer por tu negocio.',
        'slotContent' => view('components.services-grid', ['services' => $servicios])
    ])

    @include('components.section', [
        'id' => 'portafolio',
        'title' => 'Portafolio',
        'subtitle' => 'Resultados recientes de clientes.',
        'slotContent' => view('components.portfolio-grid', ['items' => $portafolios])
    ])

    @include('components.section', [
        'id' => 'clientes',
        'title' => 'Clientes',
        'subtitle' => 'Marcas que han confiado en mí.',
        'slotContent' => view('components.clients-grid', ['clients' => $clientes])
    ])

    @include('components.cta-contact')

@endsection
