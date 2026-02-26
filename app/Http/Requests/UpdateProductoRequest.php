<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'      => 'sometimes|required|string|max:255',
            'descripcion' => 'nullable|string',
            'stock'       => 'sometimes|required|integer|min:0',
            'precio'      => 'sometimes|required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'  => 'El nombre del producto es obligatorio.',
            'nombre.max'       => 'El nombre no puede superar los 255 caracteres.',
            'stock.required'   => 'El stock es obligatorio.',
            'stock.integer'    => 'El stock debe ser un número entero.',
            'stock.min'        => 'El stock no puede ser negativo.',
            'precio.required'  => 'El precio es obligatorio.',
            'precio.numeric'   => 'El precio debe ser un valor numérico.',
            'precio.min'       => 'El precio no puede ser negativo.',
        ];
    }
}
