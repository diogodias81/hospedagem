<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComodidadeRequest extends FormRequest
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
                'max:255',
                'unique:comodidades,nome'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da comodidade é obrigatório.',
            'nome.string' => 'O nome da comodidade deve ser um texto válido.',
            'nome.unique' => 'Essa comodidade já está cadastrada.',
            'nome.max' => 'O nome deve ter no máximo 255 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $nome = $this->input('nome');

        if (is_string($nome)) {
            $this->merge([
                'nome' => trim($nome),
            ]);
        }
    }
}
