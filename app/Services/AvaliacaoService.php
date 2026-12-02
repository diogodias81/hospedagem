<?php

namespace App\Services;

use App\Models\Avaliacao;
use App\Models\Reserva;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AvaliacaoService
{
    public function listarTodos()
    {
        return Avaliacao::with([
            'reserva.usuario',
            'reserva.hospedagem'
        ])->get();
    }

    public function encontrarPorId($id)
    {
        return Avaliacao::with([
            'reserva.usuario',
            'reserva.hospedagem'
        ])->findOrFail($id);
    }

    public function criar(array $dados, int $usuarioId)
    {
        return DB::transaction(function () use ($dados, $usuarioId) {

            $reserva = Reserva::lockForUpdate()
                ->findOrFail($dados['reserva_id']);

            if ($reserva->usuario_id != $usuarioId) {
                throw new AuthorizationException(
                    'Você não pode avaliar uma reserva de outro usuário.'
                );
            }

            if ($reserva->status !== 'concluida') {
                throw ValidationException::withMessages([
                    'reserva_id' => 'Somente reservas concluídas podem ser avaliadas.'
                ]);
            }

            if ($reserva->avaliacao()->exists()) {
                throw ValidationException::withMessages([
                    'reserva_id' => 'Essa reserva já possui uma avaliação.'
                ]);
            }

            return $reserva->avaliacao()->create([
                'nota' => $dados['nota'],
                'comentario' => $dados['comentario'] ?? null
            ]);
        });
    }
}
