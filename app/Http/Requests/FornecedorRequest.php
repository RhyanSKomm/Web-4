<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FornecedorRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:255'],
            'endereco' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome � obrigat�rio.',
            'nome.string' => 'O nome deve ser um texto.',
            'nome.max' => 'O nome deve conter no m�ximo 255 caracteres.',
            'documento.required' => 'O documento � obrigat�rio.',
            'documento.string' => 'O documento deve ser um texto.',
            'documento.max' => 'O documento deve conter no m�ximo 255 caracteres.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Informe um e-mail v�lido.',
            'email.max' => 'O e-mail deve conter no m�ximo 255 caracteres.',
            'endereco.required' => 'O endere�o � obrigat�rio.',
            'endereco.string' => 'O endere�o deve ser um texto.',
            'endereco.max' => 'O endere�o deve conter no m�ximo 255 caracteres.',
            'telefone.required' => 'O telefone � obrigat�rio.',
            'telefone.string' => 'O telefone deve ser um texto.',
            'telefone.max' => 'O telefone deve conter no m�ximo 255 caracteres.',
        ];
    }
}
