<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('cliente')->id ?? null;
        return [
            'nombre' => ['required', 'string', 'max:255', "unique:clientes,nombre,{$id}"],
            'slug' => ['nullable', 'string', 'max:255', "unique:clientes,slug,{$id}"],
            'sitio_web' => ['nullable', 'url'],
            'email' => ['nullable', 'email'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'notas' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
