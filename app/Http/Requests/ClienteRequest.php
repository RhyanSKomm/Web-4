<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'documento' => ['required', 'string', 'max:255'],
            'endereco' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'categoria_id' => ['required', 'exists:categoria,id'],
            'arquivo' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome � obrigat�rio.',
            'documento.required' => 'O documento � obrigat�rio.',
            'endereco.required' => 'O endere�o � obrigat�rio.',
            'telefone.required' => 'O telefone � obrigat�rio.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Informe um e-mail v�lido.',
            'categoria_id.exists' => 'Selecione uma categoria v�lida.',
            'arquivo.image' => 'Selecione uma imagem v�lida para a foto.',
            'arquivo.max' => 'A imagem deve ter no m�ximo 2 MB.',
        ];
    }
}
