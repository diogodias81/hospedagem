<?php

namespace App\Services;

use App\Models\Reserva;
use App\Models\Hospedagem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservaService
{
    public function listarTodos()
    {
        return Reserva::with([
            'usuario',
            'hospedagem',
            'pagamentos'
        ])->get();
    }

    public function encontrarPorId($id)
    {
        return Reserva::with([
            'usuario',
            'hospedagem',
            'pagamentos',
            'avaliacao'
        ])->findOrFail($id);
    }

    public function criar(array $dados, int $usuarioId)
    {
        return DB::transaction(function () use ($dados, $usuarioId) {

            $hospedagem = Hospedagem::findOrFail($dados['hospedagem_id']);

            if (!$hospedagem->ativo) {
                throw ValidationException::withMessages([
                    'hospedagem_id' => 'Esta hospedagem não está disponível.'
                ]);
            }

            if ($dados['quantidade_hospedes'] > $hospedagem->capacidade_hospedes) {
                throw ValidationException::withMessages([
                    'quantidade_hospedes' => 'A hospedagem não comporta essa quantidade de hóspedes.'
                ]);
            }

            $entrada = Carbon::parse($dados['data_entrada']);
            $saida = Carbon::parse($dados['data_saida']);

            $conflito = $hospedagem->reservas()
                ->whereIn('status', ['pendente', 'confirmada'])
                ->whereDate('data_entrada', '<', $saida->toDateString())
                ->whereDate('data_saida', '>', $entrada->toDateString())
                ->exists();

            if ($conflito) {
                throw ValidationException::withMessages([
                    'data_entrada' => 'A hospedagem já possui uma reserva nesse período.'
                ]);
            }

            $bloqueio = $hospedagem->disponibilidades()
                ->where('status', 'bloqueada')
                ->whereDate('data_inicio', '<', $saida->toDateString())
                ->whereDate('data_fim', '>=', $entrada->toDateString())
                ->exists();

            if ($bloqueio) {
                throw ValidationException::withMessages([
                    'data_entrada' => 'A hospedagem está bloqueada nesse período.'
                ]);
            }

            $valorCentavos = 0;

            for ($dia = $entrada->copy(); $dia->lt($saida); $dia->addDay()) {

                $data = $dia->toDateString();

                $preco = $hospedagem->precos()
                    ->whereDate('data_inicio', '<=', $data)
                    ->whereDate('data_fim', '>=', $data)
                    ->first();

                if (!$preco) {
                    throw ValidationException::withMessages([
                        'data_entrada' => 'Não existe preço cadastrado para todo o período da reserva.'
                    ]);
                }

                $valorCentavos += (int) round((float) $preco->valor_diaria * 100);
            }

            $valorTotal = number_format($valorCentavos / 100, 2, '.', '');

            return Reserva::create(array_merge($dados, [
                'usuario_id' => $usuarioId,
                'valor_total' => $valorTotal,
                'status' => 'pendente'
            ]));
        });
    }

    public function cancelar($id)
    {
        $reserva = Reserva::findOrFail($id);

        if (in_array($reserva->status, ['cancelada', 'concluida'])) {
            throw ValidationException::withMessages([
                'status' => 'Essa reserva não pode ser cancelada.'
            ]);
        }

        $reserva->update([
            'status' => 'cancelada'
        ]);

        return $reserva;
    }
}