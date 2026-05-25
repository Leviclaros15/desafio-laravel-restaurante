<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIngredienteRequest extends FormRequest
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
        $id = $this->route('ingrediente')?->id ?? $this->route('ingrediente');
        return [
            'nombre' => ['required', 'string', 'max:80', Rule::unique('ingredientes', 'nombre')->ignore($id)],
            'unidad_medida' => ['required', 'string', 'max:20'],
        ];
    }
}
