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
            'descricao.required' => 'A descrição é obrigatória.',
            'descricao.min' => 'A descrição deve conter pelo menos 5 caracteres.',
            'valor_compra.required' => 'O valor de compra é obrigatório.',
            'valor_compra.numeric' => 'O valor de compra deve ser um número.',
            'valor_compra.min' => 'O valor de compra não pode ser negativo.',
            'categoria_id.required' => 'A categoria é obrigatória.',
            'categoria_id.exists' => 'Selecione uma categoria válida.',
            'quantidade_estoque.required' => 'A quantidade em estoque é obrigatória.',
            'quantidade_estoque.integer' => 'A quantidade em estoque deve ser um número inteiro.',
            'quantidade_estoque.min' => 'A quantidade em estoque não pode ser negativa.',
        ];
    }
}