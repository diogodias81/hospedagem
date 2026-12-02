<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHospedagemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => [
                'bail',
                'required',
                'string',
                'max:255'
            ],

            'descricao' => [
                'bail',
                'required',
                'string'
            ],

            'tipo_propriedade' => [
                'bail',
                'required',
                'string',
                'max:100'
            ],

            'capacidade_hospedes' => [
                'bail',
                'required',
                'integer',
                'min:1'
            ],

            'quantidade_quartos' => [
                'bail',
                'required',
                'integer',
                'min:0'
            ],

            'quantidade_camas' => [
                'bail',
                'required',
                'integer',
                'min:0'
            ],

            'quantidade_banheiros' => [
                'bail',
                'required',
                'integer',
                'min:0'
            ],

            'ativo' => [
                'sometimes',
                'boolean'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'O título da hospedagem é obrigatório.',
            'titulo.string' => 'O título deve ser um texto válido.',
            'titulo.max' => 'O título deve ter no máximo 255 caracteres.',

            'descricao.required' => 'A descrição é obrigatória.',
            'descricao.string' => 'A descrição deve ser um texto válido.',

            'tipo_propriedade.required' => 'Informe o tipo de propriedade.',
            'tipo_propriedade.string' => 'O tipo de propriedade deve ser um texto válido.',
            'tipo_propriedade.max' => 'O tipo de propriedade deve ter no máximo 100 caracteres.',

            'capacidade_hospedes.required' => 'Informe a capacidade de hóspedes.',
            'capacidade_hospedes.integer' => 'A capacidade deve ser um número inteiro.',
            'capacidade_hospedes.min' => 'A capacidade deve ser de pelo menos um hóspede.',

            'quantidade_quartos.required' => 'Informe a quantidade de quartos.',
            'quantidade_quartos.integer' => 'A quantidade de quartos deve ser um número inteiro.',
            'quantidade_quartos.min' => 'A quantidade de quartos não pode ser negativa.',

            'quantidade_camas.required' => 'Informe a quantidade de camas.',
            'quantidade_camas.integer' => 'A quantidade de camas deve ser um número inteiro.',
            'quantidade_camas.min' => 'A quantidade de camas não pode ser negativa.',

            'quantidade_banheiros.required' => 'Informe a quantidade de banheiros.',
            'quantidade_banheiros.integer' => 'A quantidade de banheiros deve ser um número inteiro.',
            'quantidade_banheiros.min' => 'A quantidade de banheiros não pode ser negativa.',

            'ativo.boolean' => 'O status da hospedagem deve ser válido.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $campos = [
            'titulo',
            'descricao',
            'tipo_propriedade'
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
