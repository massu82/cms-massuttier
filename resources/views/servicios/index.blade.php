<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Servicios') }}
        </h2>
    </x-slot>

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($servicios as $servicio)
            <a href="{{ route('servicios.show', $servicio->slug) }}" class="block p-4 border rounded-lg hover:shadow">
                <h3 class="font-bold text-lg">{{ $servicio->nombre }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($servicio->descripcion, 120) }}</p>
            </a>
        @empty
            <p class="col-span-3 text-gray-500">No hay servicios disponibles.</p>
        @endforelse
    </div>
</x-app-layout>
