<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'min:5'],
            'margem_lucro' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'A descrição é obrigatória.',
            'descricao.min' => 'A descrição deve conter pelo menos 5 caracteres.',
            'margem_lucro.required' => 'A margem de lucro é obrigatória.',
            'margem_lucro.numeric' => 'A margem de lucro deve ser um número.',
            'margem_lucro.min' => 'A margem de lucro não pode ser negativa.',
        ];
    }
}