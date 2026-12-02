<?php

namespace App\Services;

use App\Models\Usuario;

class UsuarioService
{
    public function listarTodos()
    {
        return Usuario::all();
    }

    public function criar(array $dados)
    {
        return Usuario::create($dados);
    }

    public function encontrarPorId($id)
    {
        return Usuario::findOrFail($id);
    }

    public function atualizar($id, array $dados)
    {
        $usuario = Usuario::findOrFail($id);

        $usuario->update($dados);

        return $usuario;
    }

    public function deletar($id)
    {
        $usuario = Usuario::findOrFail($id);

        return $usuario->delete();
    }
}