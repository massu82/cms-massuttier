<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Clientes') }}
        </h2>
    </x-slot>

    <div class="grid md:grid-cols-4 gap-6">
        @forelse($clientes as $cliente)
            <a href="{{ route('clientes.show', $cliente->slug) }}"
               class="block p-4 border rounded-lg hover:shadow text-center">
                @if($cliente->logo_path)
                    <img src="{{ asset('storage/'.$cliente->logo_path) }}" alt="{{ $cliente->nombre }}"
                         class="mx-auto h-16 mb-2 object-contain">
                @else
                    <div class="h-16 flex items-center justify-center bg-gray-100 text-gray-500 mb-2">
                        {{ $cliente->nombre }}
                    </div>
                @endif
                <p class="font-semibold">{{ $cliente->nombre }}</p>
            </a>
        @empty
            <p class="col-span-4 text-gray-500">No hay clientes registrados.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $clientes->links() }}</div>
</x-app-layout>
