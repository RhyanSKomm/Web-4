<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FormaPagamentoItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'forma_pagamento_id' => ['required', 'exists:forma_pagamento,id'],
            'porcentagem' => ['required', 'numeric', 'min:0.01', 'max:100', 'decimal:0,2'],
            'dia' => ['required', 'integer', 'min:0', 'max:36500'],
        ];
    }

    public function messages(): array
    {
        return [
            'forma_pagamento_id.exists' => 'Forma de pagamento inv�lida.',
            'porcentagem.required' => 'Informe a porcentagem da parcela.',
            'porcentagem.numeric' => 'A porcentagem deve ser um n�mero.',
            'porcentagem.min' => 'A porcentagem deve ser maior que zero.',
            'porcentagem.max' => 'A porcentagem nao pode ultrapassar 100%.',
            'porcentagem.decimal' => 'Use no m�ximo duas casas decimais na porcentagem.',
            'dia.required' => 'Informe o prazo em dias.',
            'dia.integer' => 'O prazo deve ser um n�mero inteiro de dias.',
            'dia.min' => 'O prazo nao pode ser negativo.',
            'dia.max' => 'O prazo informado � muito grande.',
        ];
    }
}
