<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrecoHospedagemRequest extends FormRequest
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
                'exists:hospedagens,id'
            ],

            'data_inicio' => [
                'bail',
                'required',
                'date',
                'date_format:Y-m-d'
            ],

            'data_fim' => [
                'bail',
                'required',
                'date',
                'date_format:Y-m-d',
                'after:data_inicio'
            ],

            'valor_diaria' => [
                'bail',
                'required',
                'numeric',
                'min:0.01'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'hospedagem_id.required' => 'Informe a hospedagem.',
            'hospedagem_id.integer' => 'A hospedagem selecionada é inválida.',
            'hospedagem_id.exists' => 'A hospedagem não foi encontrada.',

            'data_inicio.required' => 'A data inicial é obrigatória.',
            'data_inicio.date' => 'A data inicial informada é inválida.',
            'data_inicio.date_format' => 'A data inicial deve estar no formato correto.',

            'data_fim.required' => 'A data final é obrigatória.',
            'data_fim.date' => 'A data final informada é inválida.',
            'data_fim.date_format' => 'A data final deve estar no formato correto.',
            'data_fim.after' => 'A data final deve ser posterior à inicial.',

            'valor_diaria.required' => 'O valor da diária é obrigatório.',
            'valor_diaria.numeric' => 'O valor da diária deve ser numérico.',
            'valor_diaria.min' => 'O valor da diária deve ser maior que zero.',
        ];
    }
}
