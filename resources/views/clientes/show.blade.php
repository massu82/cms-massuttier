<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $cliente->nombre }}
        </h2>
    </x-slot>

    <div class="mb-6">
        @if($cliente->logo_path)
            <img src="{{ asset('storage/'.$cliente->logo_path) }}" alt="{{ $cliente->nombre }}" class="h-20 mb-4">
        @endif

        @if($cliente->sitio_web)
            <p><strong>Sitio web:</strong> <a href="{{ $cliente->sitio_web }}" target="_blank"
                                              class="text-indigo-600 hover:underline">{{ $cliente->sitio_web }}</a></p>
        @endif

        @if($cliente->email)
            <p><strong>Email:</strong> {{ $cliente->email }}</p>
        @endif

        @if($cliente->telefono)
            <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
        @endif

        @if($cliente->notas)
            <p class="mt-2">{{ $cliente->notas }}</p>
        @endif
    </div>

    <h3 class="font-semibold text-lg mb-4">Proyectos de este cliente</h3>

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($portafolios as $p)
            <a href="{{ route('portafolio.show', $p->slug) }}" class="block p-4 border rounded-lg hover:shadow">
                <h4 class="font-bold">{{ $p->titulo }}</h4>
                <p class="text-sm text-gray-500">{{ $p->extracto }}</p>
            </a>
        @empty
            <p class="col-span-3 text-gray-500">No hay proyectos para este cliente.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $portafolios->links() }}</div>
</x-app-layout>
