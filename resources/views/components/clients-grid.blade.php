@props(['clients'])

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-6 gap-6 place-items-center">
    @forelse($clients as $c)
        <a href="{{ route('clientes.show',$c->slug) }}"
           class="w-full p-4 border rounded-xl hover:shadow transition grid place-items-center">
            @if($c->logo_path)
                <img src="{{ asset('storage/'.$c->logo_path) }}" alt="{{ $c->nombre }}" class="max-h-12 object-contain">
            @else
                <span class="text-sm text-gray-500">{{ $c->nombre }}</span>
            @endif
        </a>
    @empty
        <p class="col-span-6 text-gray-500">Aún no hay clientes.</p>
    @endforelse
</div>
