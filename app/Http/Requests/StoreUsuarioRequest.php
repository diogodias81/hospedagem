<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => [
                'bail',
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('usuarios', 'email')
            ],

            'senha' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed'
            ],

            'tipo' => [
                'bail',
                'required',
                Rule::in(['usuario', 'anfitriao'])
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.string' => 'O nome deve ser um texto válido.',
            'nome.max' => 'O nome deve ter no máximo 255 caracteres.',

            'email.required' => 'O e-mail é obrigatório.',
            'email.string' => 'O e-mail deve ser um texto válido.',
            'email.email' => 'Informe um e-mail válido.',
            'email.max' => 'O e-mail deve ter no máximo 255 caracteres.',
            'email.unique' => 'Este e-mail já está cadastrado.',

            'senha.required' => 'A senha é obrigatória.',
            'senha.string' => 'A senha deve ser um texto válido.',
            'senha.min' => 'A senha deve possuir pelo menos 8 caracteres.',
            'senha.max' => 'A senha deve ter no máximo 255 caracteres.',
            'senha.confirmed' => 'A confirmação da senha não corresponde.',

            'tipo.required' => 'Selecione o tipo de conta.',
            'tipo.in' => 'Selecione um tipo de conta válido.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $dados = [];

        $nome = $this->input('nome');
        $email = $this->input('email');

        if (is_string($nome)) {
            $dados['nome'] = trim($nome);
        }

        if (is_string($email)) {
            $dados['email'] = strtolower(trim($email));
        }

        $this->merge($dados);
    }
}
