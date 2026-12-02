<?php

namespace App\Services;

use App\Models\PrecoHospedagem;
use Illuminate\Validation\ValidationException;

class PrecoHospedagemService
{
        public function listarTodos()
    {
        return PrecoHospedagem::with('hospedagem')->get();
    }

    // Cadastrar preço
    public function criar(array $dados)
    {

        $this->verificarPeriodo(
            $dados['hospedagem_id'],
            $dados['data_inicio'],
            $dados['data_fim']
        );

        return PrecoHospedagem::create($dados);
    }

    public function encontrarPorId($id)
    {
        return PrecoHospedagem::findOrFail($id);
    }

    public function atualizar($id, array $dados)
    {
        $preco = PrecoHospedagem::findOrFail($id);

        $hospedagemId = $dados['hospedagem_id'] ?? $preco->hospedagem_id;

        $inicio = $dados['data_inicio'] ?? $preco->data_inicio->toDateString();

        $fim = $dados['data_fim'] ?? $preco->data_fim->toDateString();

        $this->verificarPeriodo($hospedagemId, $inicio, $fim, $id);

        $preco->update($dados);

        return $preco;
    }

    public function deletar($id)
    {
        $preco = PrecoHospedagem::findOrFail($id);

        return $preco->delete();
    }

    private function verificarPeriodo($hospedagemId, $inicio, $fim, $ignorarId = null)
    {
        $consulta = PrecoHospedagem::where('hospedagem_id', $hospedagemId)
            ->whereDate('data_inicio', '<=', $fim)
            ->whereDate('data_fim', '>=', $inicio);

        if ($ignorarId) {
            $consulta->where('id', '!=', $ignorarId);
        }

        if ($consulta->exists()) {
            throw ValidationException::withMessages([
                'data_inicio' => 'Já existe um preço cadastrado nesse período.'
            ]);
        }
    }
}