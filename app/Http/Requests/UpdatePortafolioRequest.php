<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePortafolioRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('portafolio')->id ?? null;
        return [
            'titulo'          => ['required','string','max:255'],
            'slug'            => ['nullable','string','max:255',"unique:portafolios,slug,{$id}"],
            'cliente_id'      => ['required','exists:clientes,id'],
            'servicio_id'     => ['required','exists:servicios,id'],
            'extracto'        => ['required','string','max:160'],
            'descripcion'     => ['required','string'],
            'cover'           => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'url_demo'        => ['nullable','url'],
            'fecha_proyecto'  => ['nullable','date'],
            'destacado'       => ['nullable','boolean'],
            'meta_title'      => ['nullable','string','max:255'],
            'meta_description'=> ['nullable','string','max:160'],
        ];
    }
}
