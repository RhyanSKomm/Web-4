<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'documento' => ['required', 'string', 'max:255'],
            'fornecedor_id' => ['required', 'exists:fornecedor,id'],
            'data' => ['required', 'date'],
            'forma_pagamento_id' => ['required', 'exists:forma_pagamento,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'documento.required' => 'O documento � obrigat�rio.',
            'fornecedor_id.required' => 'Selecione um fornecedor.',
            'fornecedor_id.exists' => 'Selecione um fornecedor v�lido.',
            'data.required' => 'Informe a data da opera�ao.',
            'data.date' => 'Informe uma data v�lida.',
            'forma_pagamento_id.required' => 'Selecione uma forma de pagamento.',
            'forma_pagamento_id.exists' => 'Forma de pagamento inv�lida.',
        ];
    }
}
