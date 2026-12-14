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
            'descricao.required' => 'A descri�ao � obrigat�ria.',
            'descricao.min' => 'A descri�ao deve conter pelo menos 5 caracteres.',
            'margem_lucro.required' => 'A margem de lucro � obrigat�ria.',
            'margem_lucro.numeric' => 'A margem de lucro deve ser um n�mero.',
            'margem_lucro.min' => 'A margem de lucro nao pode ser negativa.',
        ];
    }
}