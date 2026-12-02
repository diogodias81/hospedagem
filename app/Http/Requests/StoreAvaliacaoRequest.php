<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAvaliacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reserva_id' => [
                'required',
                'integer',
                'exists:reservas,id',
                'unique:avaliacoes,reserva_id'
            ],

            'nota' => [
                'required',
                'integer',
                'between:1,5'
            ],

            'comentario' => [
                'nullable',
                'string',
                'max:2000'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'reserva_id.required' => 'Informe a reserva.',
            'reserva_id.exists' => 'A reserva não foi encontrada.',
            'reserva_id.unique' => 'Essa reserva já possui uma avaliação.',

            'nota.required' => 'A nota é obrigatória.',
            'nota.between' => 'A nota deve estar entre 1 e 5.',

            'comentario.max' => 'O comentário deve ter no máximo 2000 caracteres.',
        ];
    }
}