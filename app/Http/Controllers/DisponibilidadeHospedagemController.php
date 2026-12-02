<?php

namespace App\Http\Controllers;

use App\Services\DisponibilidadeHospedagemService;
use App\Http\Requests\StoreDisponibilidadeHospedagemRequest;
use App\Models\Hospedagem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class DisponibilidadeHospedagemController extends Controller
{
    protected DisponibilidadeHospedagemService $disponibilidadeService;

    public function __construct(
        DisponibilidadeHospedagemService $disponibilidadeService
    ) {
        $this->disponibilidadeService = $disponibilidadeService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $disponibilidades = $this->disponibilidadeService->listarTodos();

        if (auth()->user()->tipo !== 'admin') {
            $disponibilidades = $disponibilidades->filter(function ($item) {
                return $item->hospedagem &&
                    $item->hospedagem->usuario_id == auth()->id();
            });
        }

        return view('disponibilidades.index', compact('disponibilidades'));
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

        if (auth()->user()->tipo === 'admin') {
            $hospedagens = Hospedagem::all();
        } else {
            $hospedagens = Hospedagem::where('usuario_id', auth()->id())->get();
        }

        return view('disponibilidades.create', compact('hospedagens'));
    }

    public function store(StoreDisponibilidadeHospedagemRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $dados = $request->validated();

        $hospedagem = Hospedagem::findOrFail($dados['hospedagem_id']);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $hospedagem->usuario_id == auth()->id(),
            403
        );

        $this->disponibilidadeService->criar($dados);

        return redirect()->route('disponibilidades')
            ->with('sucesso', 'Disponibilidade cadastrada com sucesso!');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $disponibilidade = $this->disponibilidadeService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $disponibilidade->hospedagem->usuario_id == auth()->id(),
            403
        );

        return view('disponibilidades.show', compact('disponibilidade'));
    }

    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $disponibilidade = $this->disponibilidadeService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $disponibilidade->hospedagem->usuario_id == auth()->id(),
            403
        );

        return view('disponibilidades.edit', compact('disponibilidade'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $disponibilidade = $this->disponibilidadeService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $disponibilidade->hospedagem->usuario_id == auth()->id(),
            403
        );

        $dados = $request->validate([
            'data_inicio' => ['sometimes', 'required', 'date'],
            'data_fim' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'in:disponivel,bloqueada']
        ]);

        $dataInicio = $dados['data_inicio'] ?? $disponibilidade->data_inicio;
        $dataFim = $dados['data_fim'] ?? $disponibilidade->data_fim;

        if (Carbon::parse($dataFim)->lessThanOrEqualTo(Carbon::parse($dataInicio))) {
            throw ValidationException::withMessages([
                'data_fim' => 'A data final deve ser posterior à data inicial.'
            ]);
        }

        $this->disponibilidadeService->atualizar($id, $dados);

        return redirect()->route('disponibilidades')
            ->with('sucesso', 'Disponibilidade atualizada com sucesso!');
    }

    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $disponibilidade = $this->disponibilidadeService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $disponibilidade->hospedagem->usuario_id == auth()->id(),
            403
        );

        $this->disponibilidadeService->deletar($id);

        return redirect()->route('disponibilidades')
            ->with('sucesso', 'Disponibilidade removida com sucesso!');
    }
}
