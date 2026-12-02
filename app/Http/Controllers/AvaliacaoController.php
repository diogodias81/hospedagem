<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAvaliacaoRequest;
use App\Models\Reserva;
use App\Services\AvaliacaoService;

class AvaliacaoController extends Controller
{
    protected AvaliacaoService $avaliacaoService;

    public function __construct(AvaliacaoService $avaliacaoService)
    {
        $this->avaliacaoService = $avaliacaoService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $avaliacoes = $this->avaliacaoService->listarTodos();

        if (auth()->user()->tipo === 'anfitriao') {
            $avaliacoes = $avaliacoes->filter(function ($avaliacao) {
                return $avaliacao->reserva &&
                    $avaliacao->reserva->hospedagem &&
                    $avaliacao->reserva->hospedagem->usuario_id == auth()->id();
            });
        } elseif (auth()->user()->tipo !== 'admin') {
            $avaliacoes = $avaliacoes->filter(function ($avaliacao) {
                return $avaliacao->reserva &&
                    $avaliacao->reserva->usuario_id == auth()->id();
            });
        }

        return view('avaliacoes.index', compact('avaliacoes'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $reservas = Reserva::with('hospedagem')
            ->where('usuario_id', auth()->id())
            ->where('status', 'concluida')
            ->whereDoesntHave('avaliacao')
            ->get();

        return view('avaliacoes.create', compact('reservas'));
    }

    public function store(StoreAvaliacaoRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->avaliacaoService->criar(
            $request->validated(),
            auth()->id()
        );

        return redirect()->route('avaliacoes')
            ->with('sucesso', 'Avaliação cadastrada com sucesso!');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $avaliacao = $this->avaliacaoService->encontrarPorId($id);

        $reserva = $avaliacao->reserva;

        $ehAdministrador = auth()->user()->tipo === 'admin';

        $ehDonoDaReserva = $reserva &&
            $reserva->usuario_id == auth()->id();

        $ehDonoDaHospedagem = $reserva &&
            $reserva->hospedagem &&
            $reserva->hospedagem->usuario_id == auth()->id();

        abort_unless(
            $ehAdministrador || $ehDonoDaReserva || $ehDonoDaHospedagem,
            403
        );

        return view('avaliacoes.show', compact('avaliacao'));
    }
}
