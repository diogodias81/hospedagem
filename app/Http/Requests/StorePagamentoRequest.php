<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reserva_id' => [
                'bail',
                'required',
                'integer',
                'exists:reservas,id'
            ],

            'metodo' => [
                'bail',
                'required',
                'string',
                Rule::in(['pix', 'cartao', 'dinheiro'])
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'reserva_id.required' => 'Informe a reserva.',
            'reserva_id.integer' => 'A reserva selecionada é inválida.',
            'reserva_id.exists' => 'A reserva informada não existe.',

            'metodo.required' => 'Informe o método de pagamento.',
            'metodo.string' => 'O método de pagamento deve ser um texto válido.',
            'metodo.in' => 'Selecione PIX, Cartão ou Dinheiro.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $metodo = $this->input('metodo');

        if (is_string($metodo)) {
            $this->merge([
                'metodo' => strtolower(trim($metodo))
            ]);
        }
    }
}
