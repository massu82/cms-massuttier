<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Nuevo proyecto</h2></x-slot>
    @include('admin.portafolios._form', ['action' => route('admin.portafolios.store'), 'method' => 'POST'])
</x-app-layout>
