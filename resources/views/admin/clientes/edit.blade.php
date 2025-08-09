<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Editar cliente</h2></x-slot>
    @include('admin.clientes._form', [
        'action' => route('admin.clientes.update', $cliente),
        'method' => 'PUT',
        'cliente' => $cliente
    ])
</x-app-layout>
