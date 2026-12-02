<?php

namespace App\Http\Controllers;

use App\Services\PagamentoService;
use App\Models\Reserva;
use App\Http\Requests\StorePagamentoRequest;

class PagamentoController extends Controller
{
    protected PagamentoService $pagamentoService;

    public function __construct(PagamentoService $pagamentoService)
    {
        $this->pagamentoService = $pagamentoService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $pagamentos = $this->pagamentoService->listarTodos();

        if (auth()->user()->tipo !== 'admin') {
            $pagamentos = $pagamentos->filter(function ($pagamento) {
                return $pagamento->reserva &&
                    $pagamento->reserva->usuario_id == auth()->id();
            });
        }

        return view('pagamentos.index', compact('pagamentos'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->tipo === 'admin') {
            $reservas = Reserva::with('hospedagem')->get();
        } else {
            $reservas = Reserva::with('hospedagem')
                ->where('usuario_id', auth()->id())
                ->get();
        }

        return view('pagamentos.create', compact('reservas'));
    }

    public function store(StorePagamentoRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $dados = $request->validated();

        $reserva = Reserva::findOrFail($dados['reserva_id']);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $reserva->usuario_id == auth()->id(),
            403
        );

        $this->pagamentoService->criarPendente(
            $dados['reserva_id'],
            $dados['metodo']
        );

        return redirect()->route('pagamentos')
            ->with('sucesso', 'Pagamento iniciado com sucesso!');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $pagamento = $this->pagamentoService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $pagamento->reserva->usuario_id == auth()->id(),
            403
        );

        return view('pagamentos.show', compact('pagamento'));
    }
}
