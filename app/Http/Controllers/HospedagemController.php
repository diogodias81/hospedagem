<?php

namespace App\Http\Controllers;

use App\Services\HospedagemService;
use App\Http\Requests\StoreHospedagemRequest;
use App\Http\Requests\VincularComodidadesRequest;
use Illuminate\Http\Request;

class HospedagemController extends Controller
{
    protected HospedagemService $hospedagemService;

    public function __construct(HospedagemService $hospedagemService)
    {
        $this->hospedagemService = $hospedagemService;
    }

    public function index()
    {
        $hospedagens = $this->hospedagemService->listarTodos();

        return view('hospedagens.index', compact('hospedagens'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(auth()->user()->tipo === 'anfitriao', 403);

        return view('hospedagens.create');
    }

    public function store(StoreHospedagemRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(auth()->user()->tipo === 'anfitriao', 403);

        $this->hospedagemService->criar(
            $request->validated(),
            auth()->id()
        );

        return redirect()->route('hospedagens')
            ->with('sucesso', 'Hospedagem cadastrada com sucesso!');
    }

    public function show($id)
    {
        $hospedagem = $this->hospedagemService->encontrarPorId($id);

        return view('hospedagens.show', compact('hospedagem'));
    }

    public function edit($id)
    {
        $hospedagem = $this->hospedagemService->encontrarPorId($id);

        $this->verificarProprietario($hospedagem);

        return view('hospedagens.edit', compact('hospedagem'));
    }

    public function update(Request $request, $id)
    {
        $hospedagem = $this->hospedagemService->encontrarPorId($id);

        $this->verificarProprietario($hospedagem);

        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'tipo_propriedade' => ['required', 'string', 'max:100'],
            'capacidade_hospedes' => ['required', 'integer', 'min:1'],
            'quantidade_quartos' => ['required', 'integer', 'min:0'],
            'quantidade_camas' => ['required', 'integer', 'min:0'],
            'quantidade_banheiros' => ['required', 'integer', 'min:0'],
            'ativo' => ['sometimes', 'boolean'],
        ]);

        $this->hospedagemService->atualizar($id, $dados);

        return redirect()->route('hospedagens')
            ->with('sucesso', 'Hospedagem atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $hospedagem = $this->hospedagemService->encontrarPorId($id);

        $this->verificarProprietario($hospedagem);

        $this->hospedagemService->deletar($id);

        return redirect()->route('hospedagens')
            ->with('sucesso', 'Hospedagem removida com sucesso!');
    }

    public function vincularComodidades(
        VincularComodidadesRequest $request,
                                   $id
    ) {
        $hospedagem = $this->hospedagemService->encontrarPorId($id);

        $this->verificarProprietario($hospedagem);

        $this->hospedagemService->sincronizarComodidades(
            $id,
            $request->validated()['comodidades']
        );

        return back()->with('sucesso', 'Comodidades vinculadas com sucesso!');
    }

    private function verificarProprietario($hospedagem): void
    {
        abort_unless(auth()->check(), 401);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            (
                auth()->user()->tipo === 'anfitriao' &&
                $hospedagem->usuario_id == auth()->id()
            ),
            403
        );
    }
}
