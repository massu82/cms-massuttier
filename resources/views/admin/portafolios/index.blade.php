<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl">Portafolios</h2>
            <a href="{{ route('admin.portafolios.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Nuevo proyecto</a>
        </div>
    </x-slot>

    <form method="GET" class="mb-4 grid md:grid-cols-4 gap-3">
        <input type="text" name="s" value="{{ request('s') }}" placeholder="Buscar por título..." class="border rounded px-3 py-2">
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
        <button class="px-4 py-2 border rounded">Filtrar</button>
    </form>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50 text-left text-sm text-gray-600">
            <tr>
                <th class="px-4 py-3">Cover</th>
                <th class="px-4 py-3">Título</th>
                <th class="px-4 py-3">Cliente</th>
                <th class="px-4 py-3">Servicio</th>
                <th class="px-4 py-3">Destacado</th>
                <th class="px-4 py-3 w-40">Acciones</th>
            </tr>
            </thead>
            <tbody class="divide-y">
            @forelse($portafolios as $p)
                <tr>
                    <td class="px-4 py-3">
                        @if($p->cover_path)
                            <img src="{{ asset('storage/'.$p->cover_path) }}" class="h-10 w-16 object-cover rounded">
                        @else
                            <div class="h-10 w-16 bg-gray-100 grid place-content-center text-xs text-gray-500">—</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $p->titulo }}</td>
                    <td class="px-4 py-3">{{ $p->cliente->nombre ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $p->servicio->nombre ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if($p->destacado)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Sí</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded">No</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.portafolios.edit',$p) }}" class="px-3 py-1 border rounded">Editar</a>
                            <form action="{{ route('admin.portafolios.destroy',$p) }}" method="POST" onsubmit="return confirm('¿Eliminar proyecto?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 border rounded text-red-600">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Sin proyectos.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $portafolios->links() }}</div>
</x-app-layout>
