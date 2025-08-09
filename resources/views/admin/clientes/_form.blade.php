@php
    $isEdit = isset($cliente);
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" x-data="{ preview: '{{ $isEdit && $cliente->logo_path ? asset('storage/'.$cliente->logo_path) : '' }}' }" class="bg-white p-6 rounded-lg shadow space-y-6">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="grid md:grid-cols-2 gap-6">
        <div>
            <x-input-label value="Nombre" />
            <x-text-input name="nombre" type="text" class="w-full" value="{{ old('nombre', $cliente->nombre ?? '') }}" required />
            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
        </div>

        <div>
            <x-input-label value="Slug (opcional)" />
            <x-text-input name="slug" type="text" class="w-full" value="{{ old('slug', $cliente->slug ?? '') }}" />
            <x-input-error :messages="$errors->get('slug')" class="mt-2" />
        </div>

        <div>
            <x-input-label value="Sitio web" />
            <x-text-input name="sitio_web" type="url" class="w-full" value="{{ old('sitio_web', $cliente->sitio_web ?? '') }}" />
            <x-input-error :messages="$errors->get('sitio_web')" class="mt-2" />
        </div>

        <div>
            <x-input-label value="Email" />
            <x-text-input name="email" type="email" class="w-full" value="{{ old('email', $cliente->email ?? '') }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label value="Teléfono" />
            <x-text-input name="telefono" type="text" class="w-full" value="{{ old('telefono', $cliente->telefono ?? '') }}" />
            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
        </div>

        <div>
            <x-input-label value="Logo (imagen)" />
            <input type="file" name="logo" accept="image/*"
                   @change="const f=$event.target.files[0]; if(f){ const r=new FileReader(); r.onload=e=>preview=e.target.result; r.readAsDataURL(f);} "
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <x-input-error :messages="$errors->get('logo')" class="mt-2" />
            <template x-if="preview">
                <img :src="preview" class="mt-2 h-20 object-contain border rounded" />
            </template>
        </div>

        <div class="md:col-span-2">
            <x-input-label value="Notas" />
            <textarea name="notas" rows="3" class="w-full border rounded px-3 py-2">{{ old('notas', $cliente->notas ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('notas')" class="mt-2" />
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.clientes.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
        <x-primary-button>Guardar</x-primary-button>
    </div>
</form>
