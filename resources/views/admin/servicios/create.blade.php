<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Nuevo servicio</h2></x-slot>
    @include('admin.servicios._form', ['action' => route('admin.servicios.store'), 'method' => 'POST'])
</x-app-layout>
