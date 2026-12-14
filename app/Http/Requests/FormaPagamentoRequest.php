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
            'descricao.required' => 'A descri�ao � obrigat�ria.',
            'descricao.string' => 'A descri�ao deve ser um texto.',
            'descricao.max' => 'A descri�ao deve conter no m�ximo 255 caracteres.',
            'numero_parcelas.required' => 'O n�mero de parcelas � obrigat�rio.',
            'numero_parcelas.integer' => 'O n�mero de parcelas deve ser um n�mero inteiro.',
            'numero_parcelas.min' => 'Informe pelo menos uma parcela.',
        ];
    }
}
