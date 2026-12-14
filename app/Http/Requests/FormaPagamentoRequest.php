<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FormaPagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'string', 'max:255'],
            'numero_parcelas' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'A descrição é obrigatória.',
            'descricao.string' => 'A descrição deve ser um texto.',
            'descricao.max' => 'A descrição deve conter no máximo 255 caracteres.',
            'numero_parcelas.required' => 'O número de parcelas é obrigatório.',
            'numero_parcelas.integer' => 'O número de parcelas deve ser um número inteiro.',
            'numero_parcelas.min' => 'Informe pelo menos uma parcela.',
        ];
    }
}
