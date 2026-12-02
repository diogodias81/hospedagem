<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VincularComodidadesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'comodidades' => [
                'bail',
                'required',
                'array',
                'min:1'
            ],

            'comodidades.*' => [
                'bail',
                'required',
                'integer',
                'distinct',
                'exists:comodidades,id'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'comodidades.required' => 'Selecione pelo menos uma comodidade.',
            'comodidades.array' => 'As comodidades devem ser enviadas em uma lista.',
            'comodidades.min' => 'Selecione pelo menos uma comodidade.',

            'comodidades.*.required' => 'Uma comodidade selecionada é inválida.',
            'comodidades.*.integer' => 'O código da comodidade deve ser válido.',
            'comodidades.*.distinct' => 'Não selecione a mesma comodidade duas vezes.',
            'comodidades.*.exists' => 'Uma das comodidades selecionadas não existe.',
        ];
    }
}
