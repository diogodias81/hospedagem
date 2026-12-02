<?php

namespace App\Http\Controllers;

use App\Services\ComodidadeService;
use App\Http\Requests\StoreComodidadeRequest;
use Illuminate\Http\Request;

class ComodidadeController extends Controller
{
    protected ComodidadeService $comodidadeService;

    public function __construct(ComodidadeService $comodidadeService)
    {
        $this->comodidadeService = $comodidadeService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $comodidades = $this->comodidadeService->listarTodos();

        return view('comodidades.index', compact('comodidades'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        return view('comodidades.create');
    }

    public function store(StoreComodidadeRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $this->comodidadeService->criar($request->validated());

        return redirect()->route('comodidades')
            ->with('sucesso', 'Comodidade cadastrada com sucesso!');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $comodidade = $this->comodidadeService->encontrarPorId($id);

        return view('comodidades.show', compact('comodidade'));
    }

    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(auth()->user()->tipo === 'admin', 403);

        $comodidade = $this->comodidadeService->encontrarPorId($id);

        return view('comodidades.edit', compact('comodidade'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(auth()->user()->tipo === 'admin', 403);

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $this->comodidadeService->atualizar($id, $dados);

        return redirect()->route('comodidades')
            ->with('sucesso', 'Comodidade atualizada com sucesso!');
    }

    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(auth()->user()->tipo === 'admin', 403);

        $this->comodidadeService->deletar($id);

        return redirect()->route('comodidades')
            ->with('sucesso', 'Comodidade removida com sucesso!');
    }
}