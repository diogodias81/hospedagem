<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnderecoHospedagemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hospedagem_id' => [
                'bail',
                'required',
                'integer',
                'exists:hospedagens,id',
                'unique:enderecos_hospedagens,hospedagem_id'
            ],

            'rua' => ['bail', 'required', 'string', 'max:255'],
            'numero' => ['bail', 'required', 'string', 'max:20'],
            'bairro' => ['bail', 'required', 'string', 'max:100'],
            'cidade' => ['bail', 'required', 'string', 'max:100'],
            'estado' => ['bail', 'required', 'string', 'max:100'],
            'pais' => ['bail', 'required', 'string', 'max:100'],
            'cep' => ['bail', 'required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'hospedagem_id.required' => 'Informe a hospedagem.',
            'hospedagem_id.integer' => 'A hospedagem selecionada é inválida.',
            'hospedagem_id.exists' => 'A hospedagem informada não existe.',
            'hospedagem_id.unique' => 'Essa hospedagem já possui um endereço.',

            'rua.required' => 'A rua é obrigatória.',
            'rua.string' => 'A rua deve ser um texto válido.',
            'rua.max' => 'A rua deve ter no máximo 255 caracteres.',

            'numero.required' => 'O número é obrigatório.',
            'numero.string' => 'O número deve ser um texto válido.',
            'numero.max' => 'O número deve ter no máximo 20 caracteres.',

            'bairro.required' => 'O bairro é obrigatório.',
            'bairro.string' => 'O bairro deve ser um texto válido.',
            'bairro.max' => 'O bairro deve ter no máximo 100 caracteres.',

            'cidade.required' => 'A cidade é obrigatória.',
            'cidade.string' => 'A cidade deve ser um texto válido.',
            'cidade.max' => 'A cidade deve ter no máximo 100 caracteres.',

            'estado.required' => 'O estado é obrigatório.',
            'estado.string' => 'O estado deve ser um texto válido.',
            'estado.max' => 'O estado deve ter no máximo 100 caracteres.',

            'pais.required' => 'O país é obrigatório.',
            'pais.string' => 'O país deve ser um texto válido.',
            'pais.max' => 'O país deve ter no máximo 100 caracteres.',

            'cep.required' => 'O CEP é obrigatório.',
            'cep.string' => 'O CEP deve ser um texto válido.',
            'cep.max' => 'O CEP deve ter no máximo 20 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $campos = [
            'rua',
            'numero',
            'bairro',
            'cidade',
            'estado',
            'pais',
            'cep'
        ];

        foreach ($campos as $campo) {
            $valor = $this->input($campo);

            if (is_string($valor)) {
                $this->merge([
                    $campo => trim($valor)
                ]);
            }
        }
    }
}
