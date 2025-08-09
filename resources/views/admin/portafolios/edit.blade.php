<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Editar proyecto</h2></x-slot>
    @include('admin.portafolios._form', [
        'action' => route('admin.portafolios.update', $portafolio),
        'method' => 'PUT',
        'portafolio' => $portafolio
    ])
</x-app-layout>
