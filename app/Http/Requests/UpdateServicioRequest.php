<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('servicio')->id ?? null;
        return [
            'nombre' => ['required', 'string', 'max:255', "unique:servicios,nombre,{$id}"],
            'slug' => ['nullable', 'string', 'max:255', "unique:servicios,slug,{$id}"],
            'descripcion' => ['required', 'string'],
            'orden' => ['nullable', 'integer'],
        ];
    }
}
