<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Nuevo cliente</h2></x-slot>
    @include('admin.clientes._form', ['action' => route('admin.clientes.store'), 'method' => 'POST'])
</x-app-layout>
