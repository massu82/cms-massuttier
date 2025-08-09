@props(['items'])

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($items as $p)
        <a href="{{ route('portafolio.show',$p->slug) }}"
           class="group block border rounded-2xl overflow-hidden hover:shadow transition">
            <div class="aspect-[16/10] bg-gray-100 overflow-hidden">
                @if($p->cover_path)
                    <img src="{{ asset('storage/'.$p->cover_path) }}" alt="{{ $p->titulo }}"
                         class="w-full h-full object-cover group-hover:scale-[1.02] transition">
                @endif
            </div>
            <div class="p-5">
                <h3 class="font-semibold">{{ $p->titulo }}</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $p->extracto }}</p>
                <div class="mt-3 text-xs text-gray-500">
                    {{ $p->servicio->nombre ?? '—' }} · {{ $p->cliente->nombre ?? '—' }}
                </div>
            </div>
        </a>
    @empty
        <p class="col-span-3 text-gray-500">Aún no hay proyectos.</p>
    @endforelse
</div>
