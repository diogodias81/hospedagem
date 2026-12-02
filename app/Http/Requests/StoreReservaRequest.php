<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservaRequest extends FormRequest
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

            'data_entrada' => [
                'bail',
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today'
            ],

            'data_saida' => [
                'bail',
                'required',
                'date_format:Y-m-d',
                'after:data_entrada'
            ],

            'quantidade_hospedes' => [
                'bail',
                'required',
                'integer',
                'min:1'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'hospedagem_id.required' => 'Selecione uma hospedagem.',
            'hospedagem_id.integer' => 'A hospedagem selecionada é inválida.',
            'hospedagem_id.exists' => 'A hospedagem não foi encontrada.',

            'data_entrada.required' => 'A data de entrada é obrigatória.',
            'data_entrada.date_format' => 'A data de entrada deve estar no formato correto.',
            'data_entrada.after_or_equal' => 'A entrada não pode ser em uma data passada.',

            'data_saida.required' => 'A data de saída é obrigatória.',
            'data_saida.date_format' => 'A data de saída deve estar no formato correto.',
            'data_saida.after' => 'A saída deve ser posterior à entrada.',

            'quantidade_hospedes.required' => 'Informe a quantidade de hóspedes.',
            'quantidade_hospedes.integer' => 'A quantidade de hóspedes deve ser um número inteiro.',
            'quantidade_hospedes.min' => 'A reserva deve possuir pelo menos um hóspede.',
        ];
    }
}