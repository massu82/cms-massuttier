<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">{{ $p->titulo }}</h2></x-slot>
    <article class="prose">
        {!! $p->descripcion !!}
    </article>
</x-app-layout>
