@php $isEdit = isset($servicio); @endphp

<form action="{{ $action }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-6">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="grid md:grid-cols-2 gap-6">
        <div>
            <x-input-label value="Nombre" />
            <x-text-input name="nombre" type="text" class="w-full" value="{{ old('nombre', $servicio->nombre ?? '') }}" required />
            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
        </div>

        <div>
            <x-input-label value="Slug (opcional)" />
            <x-text-input name="slug" type="text" class="w-full" value="{{ old('slug', $servicio->slug ?? '') }}" />
            <x-input-error :messages="$errors->get('slug')" class="mt-2" />
        </div>

        <div class="md:col-span-2">
            <x-input-label value="Descripción" />
            <textarea name="descripcion" rows="4" class="w-full border rounded px-3 py-2">{{ old('descripcion', $servicio->descripcion ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
        </div>

        <div>
            <x-input-label value="Orden" />
            <x-text-input name="orden" type="number" class="w-full" value="{{ old('orden', $servicio->orden ?? 0) }}" />
            <x-input-error :messages="$errors->get('orden')" class="mt-2" />
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.servicios.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
        <x-primary-button>Guardar</x-primary-button>
    </div>
</form>
