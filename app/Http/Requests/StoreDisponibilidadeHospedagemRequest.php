<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDisponibilidadeHospedagemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hospedagem_id' => [
                'required',
                'integer',
                'exists:hospedagens,id'
            ],

            'data_inicio' => [
                'required',
                'date',
                'date_format:Y-m-d'
            ],

            'data_fim' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'after:data_inicio'
            ],

            'status' => [
                'required',
                Rule::in(['disponivel', 'bloqueada'])
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'hospedagem_id.required' => 'Informe a hospedagem.',
            'hospedagem_id.integer' => 'A hospedagem selecionada é inválida.',
            'hospedagem_id.exists' => 'A hospedagem não foi encontrada.',

            'data_inicio.required' => 'Informe a data inicial.',
            'data_inicio.date' => 'A data inicial informada é inválida.',
            'data_inicio.date_format' => 'A data inicial deve estar no formato correto.',

            'data_fim.required' => 'Informe a data final.',
            'data_fim.date' => 'A data final informada é inválida.',
            'data_fim.date_format' => 'A data final deve estar no formato correto.',
            'data_fim.after' => 'A data final deve ser posterior à data inicial.',

            'status.required' => 'Informe o status da disponibilidade.',
            'status.in' => 'O status informado não é válido.',
        ];
    }
}
