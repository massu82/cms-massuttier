<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Clientes</h2>
            <a href="{{ route('admin.clientes.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Nuevo
                cliente</a>
        </div>
    </x-slot>

    <form method="GET" class="mb-4">
        <input type="text" name="s" value="{{ request('s') }}" placeholder="Buscar por nombre..."
               class="border rounded px-3 py-2 w-full md:w-80">
    </form>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50 text-left text-sm text-gray-600">
            <tr>
                <th class="px-4 py-3">Logo</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Sitio</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Teléfono</th>
                <th class="px-4 py-3 w-40">Acciones</th>
            </tr>
            </thead>
            <tbody class="divide-y">
            @forelse($clientes as $c)
                <tr>
                    <td class="px-4 py-3">
                        @if($c->logo_path)
                            <img src="{{ asset('storage/'.$c->logo_path) }}" class="h-10 w-10 object-contain" alt="">
                        @else
                            <div class="h-10 w-10 bg-gray-100 grid place-content-center text-xs text-gray-500">—</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $c->nombre }}</td>
                    <td class="px-4 py-3">
                        @if($c->sitio_web)
                            <a href="{{ $c->sitio_web }}" target="_blank" class="text-indigo-600 hover:underline">Visitar</a>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $c->email }}</td>
                    <td class="px-4 py-3">{{ $c->telefono }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.clientes.edit',$c) }}" class="px-3 py-1 border rounded">Editar</a>
                            <form action="{{ route('admin.clientes.destroy',$c) }}" method="POST"
                                  onsubmit="return confirm('¿Eliminar cliente?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 border rounded text-red-600">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Sin clientes.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $clientes->links() }}</div>
</x-app-layout>
