<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $servicio->nombre }}
        </h2>
    </x-slot>

    <div class="mb-6">
        <p class="text-gray-700">{{ $servicio->descripcion }}</p>
    </div>

    <h3 class="font-semibold text-lg mb-4">Proyectos de este servicio</h3>

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($portafolios as $p)
            <a href="{{ route('portafolio.show', $p->slug) }}" class="block p-4 border rounded-lg hover:shadow">
                <h4 class="font-bold">{{ $p->titulo }}</h4>
                <p class="text-sm text-gray-500">{{ $p->extracto }}</p>
            </a>
        @empty
            <p class="col-span-3 text-gray-500">No hay proyectos para este servicio.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $portafolios->links() }}</div>
</x-app-layout>
