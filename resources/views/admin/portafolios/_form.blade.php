@php
    $isEdit = isset($portafolio);
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
      x-data="{
        coverPreview: '{{ $isEdit && $portafolio->cover_path ? asset('storage/'.$portafolio->cover_path) : '' }}'
      }"
      class="bg-white p-6 rounded-lg shadow space-y-6">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="grid md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <x-input-label value="Título"/>
            <x-text-input name="titulo" type="text" class="w-full"
                          value="{{ old('titulo', $portafolio->titulo ?? '') }}" required/>
            <x-input-error :messages="$errors->get('titulo')" class="mt-2"/>
        </div>

        <div>
            <x-input-label value="Slug (opcional)"/>
            <x-text-input name="slug" type="text" class="w-full" value="{{ old('slug', $portafolio->slug ?? '') }}"/>
            <x-input-error :messages="$errors->get('slug')" class="mt-2"/>
        </div>

        <div>
            <x-input-label value="Cliente"/>
            <select name="cliente_id" class="w-full border rounded px-3 py-2" required>
                <option value="">Seleccione...</option>
                @foreach($clientes as $c)
                    <option
                        value="{{ $c->id }}" @selected(old('cliente_id', $portafolio->cliente_id ?? null)==$c->id)>{{ $c->nombre }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('cliente_id')" class="mt-2"/>
        </div>

        <div>
            <x-input-label value="Servicio"/>
            <select name="servicio_id" class="w-full border rounded px-3 py-2" required>
                <option value="">Seleccione...</option>
                @foreach($servicios as $s)
                    <option
                        value="{{ $s->id }}" @selected(old('servicio_id', $portafolio->servicio_id ?? null)==$s->id)>{{ $s->nombre }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('servicio_id')" class="mt-2"/>
        </div>

        <div class="md:col-span-2">
            <x-input-label value="Extracto (máx 160 caracteres)"/>
            <input type="text" name="extracto" maxlength="160" class="w-full border rounded px-3 py-2"
                   value="{{ old('extracto', $portafolio->extracto ?? '') }}">
            <x-input-error :messages="$errors->get('extracto')" class="mt-2"/>
        </div>

        <div class="md:col-span-2">
            <x-input-label value="Descripción (HTML permitido)"/>
            <textarea name="descripcion" rows="6"
                      class="w-full border rounded px-3 py-2">{{ old('descripcion', $portafolio->descripcion ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('descripcion')" class="mt-2"/>
        </div>

        <div>
            <x-input-label value="Cover (imagen)"/>
            <input type="file" name="cover" accept="image/*"
                   @change="const f=$event.target.files[0]; if(f){ const r=new FileReader(); r.onload=e=>coverPreview=e.target.result; r.readAsDataURL(f);} "
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <x-input-error :messages="$errors->get('cover')" class="mt-2"/>
            <template x-if="coverPreview">
                <img :src="coverPreview" class="mt-2 h-28 w-full max-w-sm object-cover border rounded"/>
            </template>
        </div>

        <div>
            <x-input-label value="URL demo (opcional)"/>
            <x-text-input name="url_demo" type="url" class="w-full"
                          value="{{ old('url_demo', $portafolio->url_demo ?? '') }}"/>
            <x-input-error :messages="$errors->get('url_demo')" class="mt-2"/>
        </div>

        <div>
            <x-input-label value="Fecha del proyecto"/>
            <x-text-input name="fecha_proyecto" type="date" class="w-full"
                          value="{{ old('fecha_proyecto', isset($portafolio->fecha_proyecto) ? $portafolio->fecha_proyecto->format('Y-m-d') : '') }}"/>
            <x-input-error :messages="$errors->get('fecha_proyecto')" class="mt-2"/>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="destacado" value="1"
                   @checked(old('destacado', $portafolio->destacado ?? false)) class="h-4 w-4">
            <label class="text-sm text-gray-700">Marcar como destacado</label>
        </div>

        <div class="md:col-span-2 grid md:grid-cols-2 gap-6">
            <div>
                <x-input-label value="Meta title (opcional)"/>
                <x-text-input name="meta_title" type="text" class="w-full"
                              value="{{ old('meta_title', $portafolio->meta_title ?? '') }}"/>
                <x-input-error :messages="$errors->get('meta_title')" class="mt-2"/>
            </div>
            <div>
                <x-input-label value="Meta description (opcional)"/>
                <input type="text" name="meta_description" maxlength="160" class="w-full border rounded px-3 py-2"
                       value="{{ old('meta_description', $portafolio->meta_description ?? '') }}">
                <x-input-error :messages="$errors->get('meta_description')" class="mt-2"/>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.portafolios.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
        <x-primary-button>Guardar</x-primary-button>
    </div>
</form>
