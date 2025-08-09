<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Editar servicio</h2></x-slot>
    @include('admin.servicios._form', [
        'action' => route('admin.servicios.update', $servicio),
        'method' => 'PUT',
        'servicio' => $servicio
    ])
</x-app-layout>
