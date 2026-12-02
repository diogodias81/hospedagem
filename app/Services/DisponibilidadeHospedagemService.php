<?php

namespace App\Services;

use App\Models\DisponibilidadeHospedagem;
use App\Models\Hospedagem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DisponibilidadeHospedagemService
{
    public function listarTodos()
    {
        return DisponibilidadeHospedagem::with('hospedagem')->get();
    }

    public function criar(array $dados): DisponibilidadeHospedagem
    {
        return DB::transaction(function () use ($dados) {

            $hospedagem = Hospedagem::lockForUpdate()
                ->findOrFail($dados['hospedagem_id']);

            $dataInicio = Carbon::parse($dados['data_inicio']);
            $dataFim = Carbon::parse($dados['data_fim']);

            $this->validarPeriodo($dataInicio, $dataFim);

            $this->verificarConflito(
                $hospedagem,
                $dataInicio,
                $dataFim
            );

            unset($dados['hospedagem_id']);

            return $hospedagem->disponibilidades()->create($dados);
        });
    }

    public function encontrarPorId(int $id): DisponibilidadeHospedagem
    {
        return DisponibilidadeHospedagem::with('hospedagem')
            ->findOrFail($id);
    }

    public function atualizar(int $id, array $dados): DisponibilidadeHospedagem
    {
        return DB::transaction(function () use ($id, $dados) {

            $disponibilidade = DisponibilidadeHospedagem::findOrFail($id);

            $hospedagem = Hospedagem::lockForUpdate()
                ->findOrFail($disponibilidade->hospedagem_id);

            $dataInicio = Carbon::parse(
                $dados['data_inicio'] ?? $disponibilidade->data_inicio
            );

            $dataFim = Carbon::parse(
                $dados['data_fim'] ?? $disponibilidade->data_fim
            );

            $this->validarPeriodo($dataInicio, $dataFim);

            $this->verificarConflito(
                $hospedagem,
                $dataInicio,
                $dataFim,
                $disponibilidade->id
            );

            unset($dados['hospedagem_id']);

            $disponibilidade->update($dados);

            return $disponibilidade->load('hospedagem');
        });
    }

    public function deletar(int $id): bool
    {
        $disponibilidade = DisponibilidadeHospedagem::findOrFail($id);

        return $disponibilidade->delete();
    }

    private function validarPeriodo(
        Carbon $dataInicio,
        Carbon $dataFim
    ): void {
        if ($dataFim->lessThanOrEqualTo($dataInicio)) {
            throw ValidationException::withMessages([
                'data_fim' => 'A data final deve ser posterior à data inicial.'
            ]);
        }
    }

    private function verificarConflito(
        Hospedagem $hospedagem,
        Carbon $dataInicio,
        Carbon $dataFim,
        ?int $ignorarId = null
    ): void {
        $consulta = $hospedagem->disponibilidades()
            ->whereDate('data_inicio', '<=', $dataFim->toDateString())
            ->whereDate('data_fim', '>=', $dataInicio->toDateString());

        if ($ignorarId !== null) {
            $consulta->where('id', '!=', $ignorarId);
        }

        if ($consulta->exists()) {
            throw ValidationException::withMessages([
                'data_inicio' => 'Já existe um período de disponibilidade cadastrado para essas datas.'
            ]);
        }
    }
}
