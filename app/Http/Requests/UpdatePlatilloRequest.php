<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlatilloRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'restaurante_id' => ['required', 'integer', 'exists:restaurantes,id'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'disponible' => ['sometimes', 'boolean'],
            'ingredientes' => ['nullable', 'array'],
            'ingredientes.*' => ['integer', 'exists:ingredientes,id'],
        ];
    }
}
