<?php

namespace App\Services;

use App\Models\EnderecoHospedagem;
use App\Models\Hospedagem;
use Illuminate\Validation\ValidationException;

class EnderecoHospedagemService
{
    public function listarTodos()
    {
        return EnderecoHospedagem::with('hospedagem')->get();
    }

    public function criar(int $hospedagemId, array $dados): EnderecoHospedagem
    {
        $hospedagem = Hospedagem::findOrFail($hospedagemId);

        if ($hospedagem->endereco()->exists()) {
            throw ValidationException::withMessages([
                'hospedagem_id' => 'Esta hospedagem já possui um endereço cadastrado.'
            ]);
        }

        unset($dados['hospedagem_id']);

        return $hospedagem->endereco()->create($dados);
    }

    public function encontrarPorId(int $id): EnderecoHospedagem
    {
        return EnderecoHospedagem::with('hospedagem')->findOrFail($id);
    }

    public function atualizar(int $id, array $dados): EnderecoHospedagem
    {
        $endereco = EnderecoHospedagem::findOrFail($id);

        unset($dados['hospedagem_id']);

        $endereco->update($dados);

        return $endereco->load('hospedagem');
    }

    public function deletar(int $id): bool
    {
        $endereco = EnderecoHospedagem::findOrFail($id);

        return $endereco->delete();
    }
}
