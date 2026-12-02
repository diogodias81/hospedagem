<?php

namespace App\Services;

use App\Models\Comodidade;

class ComodidadeService
{
    public function listarTodos()
    {
        return Comodidade::all();
    }

    public function criar(array $dados)
    {
        return Comodidade::create($dados);
    }

    public function encontrarPorId($id)
    {
        return Comodidade::findOrFail($id);
    }

    public function atualizar($id, array $dados)
    {
        $comodidade = Comodidade::findOrFail($id);

        $comodidade->update($dados);

        return $comodidade;
    }

    public function deletar($id)
    {
        $comodidade = Comodidade::findOrFail($id);

        return $comodidade->delete();
    }
}