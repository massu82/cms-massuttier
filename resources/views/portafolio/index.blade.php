<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Portafolio</h2></x-slot>
    <form class="flex gap-2 mb-4">
        <input type="text" name="s" value="{{ request('s') }}" placeholder="Buscar..." class="border rounded px-3 py-2">
        <select name="servicio" class="border rounded px-3 py-2">
            <option value="">Servicio</option>
            @foreach($servicios as $s)
                <option value="{{ $s->id }}" @selected(request('servicio')==$s->id)>{{ $s->nombre }}</option>
            @endforeach
        </select>
        <select name="cliente" class="border rounded px-3 py-2">
            <option value="">Cliente</option>
            @foreach($clientes as $c)
                <option value="{{ $c->id }}" @selected(request('cliente')==$c->id)>{{ $c->nombre }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 bg-black text-white rounded">Filtrar</button>
    </form>

    <div class="grid md:grid-cols-3 gap-6">
        @foreach($portafolios as $p)
            <a href="{{ route('portafolio.show',$p->slug) }}" class="block p-4 border rounded-lg">
                <h3 class="font-bold">{{ $p->titulo }}</h3>
                <p class="text-sm text-gray-500">{{ $p->extracto }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6">{{ $portafolios->links() }}</div>
</x-app-layout>

