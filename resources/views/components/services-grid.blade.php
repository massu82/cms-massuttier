@props(['services'])

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($services as $s)
        <a href="{{ route('servicios.show',$s->slug) }}" class="block p-6 border rounded-2xl hover:shadow transition">
            <h3 class="font-semibold text-lg">{{ $s->nombre }}</h3>
            <p class="text-sm text-gray-600 mt-2">{{ Str::limit($s->descripcion,120) }}</p>
        </a>
    @empty
        <p class="col-span-3 text-gray-500">Aún no hay servicios.</p>
    @endforelse
</div>
