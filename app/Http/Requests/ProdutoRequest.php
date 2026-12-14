<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'min:5'],
            'valor_compra' => ['required', 'numeric', 'min:0'],
            'categoria_id' => ['required', 'exists:App\Models\Categoria,id'],
            'quantidade_estoque' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'A descri�ao � obrigat�ria.',
            'descricao.min' => 'A descri�ao deve conter pelo menos 5 caracteres.',
            'valor_compra.required' => 'O valor de compra � obrigat�rio.',
            'valor_compra.numeric' => 'O valor de compra deve ser um n�mero.',
            'valor_compra.min' => 'O valor de compra nao pode ser negativo.',
            'categoria_id.required' => 'A categoria � obrigat�ria.',
            'categoria_id.exists' => 'Selecione uma categoria v�lida.',
            'quantidade_estoque.required' => 'A quantidade em estoque � obrigat�ria.',
            'quantidade_estoque.integer' => 'A quantidade em estoque deve ser um n�mero inteiro.',
            'quantidade_estoque.min' => 'A quantidade em estoque nao pode ser negativa.',
        ];
    }
}