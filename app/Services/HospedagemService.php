<?php

namespace App\Services;

use App\Models\Hospedagem;
use App\Models\Usuario;
use Illuminate\Auth\Access\AuthorizationException;

class HospedagemService
{
    public function listarTodos()
    {
        return Hospedagem::with([
            'usuario',
            'endereco',
            'comodidades'
        ])->get();
    }

    public function criar(array $dados, int $usuarioId): Hospedagem
    {
        $usuario = Usuario::findOrFail($usuarioId);

        if ($usuario->tipo !== 'anfitriao') {
            throw new AuthorizationException(
                'Somente anfitriões podem cadastrar hospedagens.'
            );
        }

        unset($dados['usuario_id']);

        return $usuario->hospedagens()->create($dados);
    }

    public function encontrarPorId($id)
    {
        return Hospedagem::with([
            'usuario',
            'endereco',
            'comodidades',
            'precos',
            'disponibilidades'
        ])->findOrFail($id);
    }

    public function atualizar($id, array $dados)
    {
        $hospedagem = Hospedagem::findOrFail($id);

        unset($dados['usuario_id']);

        $hospedagem->update($dados);

        return $hospedagem;
    }

    public function deletar($id)
    {
        $hospedagem = Hospedagem::findOrFail($id);

        return $hospedagem->delete();
    }

    public function sincronizarComodidades($id, array $comodidades)
    {
        $hospedagem = Hospedagem::findOrFail($id);

        return $hospedagem->comodidades()->sync($comodidades);
    }
}
