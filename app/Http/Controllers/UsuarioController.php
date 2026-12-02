<?php

namespace App\Http\Controllers;

use App\Services\UsuarioService;
use App\Http\Requests\StoreUsuarioRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    protected UsuarioService $usuarioService;

    public function __construct(UsuarioService $usuarioService)
    {
        $this->usuarioService = $usuarioService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(auth()->user()->tipo === 'admin', 403);

        $usuarios = $this->usuarioService->listarTodos();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(StoreUsuarioRequest $request)
    {
        $this->usuarioService->criar($request->validated());

        return redirect()->route('login')
            ->with('sucesso', 'Usuário cadastrado com sucesso!');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $usuario = $this->usuarioService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            auth()->id() == $usuario->id,
            403
        );

        return view('usuarios.show', compact('usuario'));
    }

    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $usuario = $this->usuarioService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            auth()->id() == $usuario->id,
            403
        );

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $usuario = $this->usuarioService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            auth()->id() == $usuario->id,
            403
        );

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('usuarios', 'email')->ignore($usuario->id)
            ],
            'senha' => ['nullable', 'string', 'min:8', 'confirmed']
        ]);

        if (empty($dados['senha'])) {
            unset($dados['senha']);
        }

        $this->usuarioService->atualizar($id, $dados);

        if ((int) auth()->id() === (int) $usuario->id) {
            return redirect()->route('usuarios.show', $usuario->id)
                ->with('sucesso', 'Perfil atualizado com sucesso!');
        }

        return redirect()->route('usuarios')
            ->with('sucesso', 'Usuário atualizado com sucesso!');
    }

    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(auth()->user()->tipo === 'admin', 403);

        abort_if(
            (int) $id === (int) auth()->id(),
            403,
            'Você não pode excluir sua própria conta de administrador.'
        );

        $this->usuarioService->deletar($id);

        return redirect()->route('usuarios')
            ->with('sucesso', 'Usuário removido com sucesso!');
    }
}
