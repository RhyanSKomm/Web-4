<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'documento' => ['required', 'string', 'max:255'],
            'cliente_id' => ['required', 'exists:cliente,id'],
            'data' => ['required', 'date'],
            'forma_pagamento_id' => ['required', 'exists:forma_pagamento,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'documento.required' => 'O documento � obrigat�rio.',
            'cliente_id.required' => 'Selecione um cliente.',
            'cliente_id.exists' => 'Selecione um cliente v�lido.',
            'data.required' => 'Informe a data da opera�ao.',
            'data.date' => 'Informe uma data v�lida.',
            'forma_pagamento_id.required' => 'Selecione uma forma de pagamento.',
            'forma_pagamento_id.exists' => 'Forma de pagamento inv�lida.',
        ];
    }
}
