<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl">Servicios</h2>
            <a href="{{ route('admin.servicios.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Nuevo servicio</a>
        </div>
    </x-slot>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50 text-left text-sm text-gray-600">
            <tr>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Orden</th>
                <th class="px-4 py-3 w-40">Acciones</th>
            </tr>
            </thead>
            <tbody class="divide-y">
            @forelse($servicios as $s)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $s->nombre }}</td>
                    <td class="px-4 py-3">{{ $s->orden }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.servicios.edit',$s) }}" class="px-3 py-1 border rounded">Editar</a>
                            <form action="{{ route('admin.servicios.destroy',$s) }}" method="POST" onsubmit="return confirm('¿Eliminar servicio?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 border rounded text-red-600">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Sin servicios.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $servicios->links() }}</div>
</x-app-layout>
