@props([
  'title' => 'Construyo experiencias web que venden.',
  'subtitle' => 'Freelancer en diseño web, SEO y marketing. Portafolio, clientes y resultados.',
  'ctaText' => 'Hablemos de tu proyecto',
  'ctaHref' => '#contacto',
  'image' => null
])

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid md:grid-cols-2 gap-10 items-center">
    <div>
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">{{ $title }}</h1>
        <p class="text-lg text-gray-600 mt-4">{{ $subtitle }}</p>
        <div class="mt-8 flex items-center gap-3">
            <a href="{{ $ctaHref }}"
               class="px-5 py-3 rounded-lg bg-black text-white hover:bg-gray-900">{{ $ctaText }}</a>
            <a href="#portafolio" class="px-5 py-3 rounded-lg border hover:bg-gray-50">Ver trabajos</a>
        </div>
    </div>
    <div>
        @if($image)
            <img src="{{ $image }}" alt="Hero" class="w-full rounded-2xl shadow-lg object-cover">
        @else
            <div class="aspect-video bg-gray-100 rounded-2xl grid place-content-center text-gray-400">Tu imagen aquí
            </div>
        @endif
    </div>
</section>
